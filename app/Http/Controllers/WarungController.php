<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\OperationalExpense;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class WarungController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('kasir.index');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('kasir.index');
        }

        return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // HALAMAN & PROSES DAFTAR AKUN BARU
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('kasir.index');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'recovery_pin' => 'required|digits:6',
        ], [
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk atau gunakan Lupa Password.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'recovery_pin.digits' => 'PIN Pemulihan wajib terdiri dari tepat 6 digit angka.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'recovery_pin' => Hash::make($validated['recovery_pin']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('kasir.index')->with('success', 'Akun warung berhasil dibuat! Simpan baik-baik 6 digit PIN pemulihan Anda.');
    }

    // HALAMAN & PROSES LUPA PASSWORD (DENGAN PROTEKSI PIN & RATE LIMITER)
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'recovery_pin' => 'required|digits:6',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'recovery_pin.digits' => 'PIN Pemulihan harus 6 digit angka.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        // Perlindungan anti-tebak PIN (maksimal 5x percobaan per menit)
        $throttleKey = 'reset-pin:' . $request->ip() . ':' . strtolower($request->email);
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors(['email' => "Terlalu banyak percobaan gagal. Coba lagi dalam {$seconds} detik."]);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !$user->recovery_pin || !Hash::check($request->recovery_pin, $user->recovery_pin)) {
            RateLimiter::hit($throttleKey, 60);
            return back()->withErrors(['recovery_pin' => 'Email atau 6 digit PIN Pemulihan tidak sesuai.'])->onlyInput('email');
        }

        RateLimiter::clear($throttleKey);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('status', 'Kata sandi berhasil diperbarui! Silakan masuk dengan kata sandi baru Anda.');
    }

    // TAB 1: KASIR POS TUNAI
    public function kasir()
    {
        $userId = Auth::id();
        $products = Product::where('user_id', $userId)->orderBy('name')->get();
        $todayOmzet = Transaction::where('user_id', $userId)->whereDate('created_at', today())->sum('total_amount');
        $todayProfit = Transaction::where('user_id', $userId)->whereDate('created_at', today())->sum('gross_profit');
        $lowStockCount = Product::where('user_id', $userId)->whereColumn('stock', '<=', 'min_stock')->count();

        return view('kasir.index', compact('products', 'todayOmzet', 'todayProfit', 'lowStockCount'));
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'cash_received' => 'required|integer|min:0',
        ]);

        $userId = Auth::id();

        return DB::transaction(function () use ($data, $userId) {
            $totalAmount = 0;
            $totalCost = 0;
            $lineItems = [];

            foreach ($data['items'] as $cartItem) {
                $product = Product::where('user_id', $userId)->lockForUpdate()->findOrFail($cartItem['id']);
                if ($product->stock < $cartItem['qty']) {
                    return response()->json([
                        'success' => false,
                        'message' => "Stok {$product->name} tidak mencukupi (Sisa: {$product->stock})."
                    ], 422);
                }

                $subtotal = $product->selling_price * $cartItem['qty'];
                $costSubtotal = $product->cost_price * $cartItem['qty'];

                $totalAmount += $subtotal;
                $totalCost += $costSubtotal;

                $lineItems[] = [
                    'product' => $product,
                    'qty' => $cartItem['qty'],
                    'subtotal' => $subtotal,
                ];
            }

            if ($data['cash_received'] < $totalAmount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Uang tunai yang diterima kurang dari total belanja.'
                ], 422);
            }

            $changeAmount = $data['cash_received'] - $totalAmount;

            $transaction = Transaction::create([
                'user_id' => $userId,
                'invoice_code' => 'INV-' . now()->format('YmdHis'),
                'total_amount' => $totalAmount,
                'total_cost' => $totalCost,
                'gross_profit' => $totalAmount - $totalCost,
                'cash_received' => $data['cash_received'],
                'change_amount' => $changeAmount,
            ]);

            foreach ($lineItems as $item) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['qty'],
                    'cost_price' => $item['product']->cost_price,
                    'selling_price' => $item['product']->selling_price,
                    'subtotal' => $item['subtotal'],
                ]);

                $item['product']->decrement('stock', $item['qty']);
            }

            return response()->json([
                'success' => true,
                'invoice_code' => $transaction->invoice_code,
                'total_amount' => $totalAmount,
                'cash_received' => $data['cash_received'],
                'change_amount' => $changeAmount,
            ]);
        });
    }

    // TAB 2: BARANG & STOK (AUTO-PO)
    public function barang(AnalyticsService $analytics)
    {
        $products = Product::where('user_id', Auth::id())
            ->orderByRaw('CASE WHEN stock <= min_stock THEN 0 ELSE 1 END')
            ->orderBy('stock', 'asc')
            ->get();
        $autoPo = $analytics->getAutoPoList();

        return view('barang.index', compact('products', 'autoPo'));
    }

    public function storeBarang(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'unit' => 'required|string',
            'cost_price' => 'required|integer|min:0',
            'selling_price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:1',
        ]);

        $validated['user_id'] = Auth::id();

        Product::create($validated);
        return back()->with('success', 'Barang baru berhasil ditambahkan!');
    }

    public function restockBarang(Request $request, Product $product)
    {
        abort_if($product->user_id !== Auth::id(), 403);

        $request->validate(['add_stock' => 'required|integer|min:1']);
        $product->increment('stock', $request->add_stock);
        return back()->with('success', "Stok {$product->name} berhasil ditambah +{$request->add_stock}!");
    }

    // TAB 3: ANALITIK CERDAS (BIG DATA & SNA)
    public function analitik(AnalyticsService $analytics)
    {
        $forecast = $analytics->getDemandForecast();
        $associations = $analytics->getProductAssociations();

        return view('analitik.index', compact('forecast', 'associations'));
    }

    // TAB 4: LAPORAN KEUANGAN
    public function laporan(Request $request)
    {
        $userId = Auth::id();
        $period = $request->get('period', 'all');
        $trxQuery = Transaction::where('user_id', $userId);
        $expQuery = OperationalExpense::where('user_id', $userId);

        if ($period === 'today') {
            $trxQuery->whereDate('created_at', today());
            $expQuery->whereDate('expense_date', today());
        } elseif ($period === 'week') {
            $trxQuery->where('created_at', '>=', now()->subDays(7));
            $expQuery->where('expense_date', '>=', now()->subDays(7)->toDateString());
        }

        $omzet = (int) $trxQuery->sum('total_amount');
        $modal = (int) $trxQuery->sum('total_cost');
        $labaKotor = (int) $trxQuery->sum('gross_profit');
        $biayaOperasional = (int) $expQuery->sum('amount');
        $untungBersih = $labaKotor - $biayaOperasional;

        $recentTransactions = Transaction::where('user_id', $userId)->with('items.product')->latest()->take(10)->get();
        $expenses = OperationalExpense::where('user_id', $userId)->latest()->take(5)->get();

        return view('laporan.index', compact(
            'period', 'omzet', 'modal', 'labaKotor', 'biayaOperasional', 'untungBersih', 'recentTransactions', 'expenses'
        ));
    }

    public function storeExpense(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|integer|min:1',
        ]);

        OperationalExpense::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'expense_date' => now()->toDateString(),
        ]);

        return back()->with('success', 'Biaya operasional berhasil dicatat!');
    }
}