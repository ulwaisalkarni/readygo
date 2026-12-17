<?php

namespace App\Http\Controllers;

use App\Models\RgCategory;
use App\Models\RgHistory;
use App\Models\RgItem;
use App\Models\RgSearchLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ReadyGoController extends Controller
{
    private function ensureSeeded(): void
    {
        // Pastikan akun demo tersedia di database
        User::firstOrCreate(
            ['email' => 'fulan@readygo.id'],
            [
                'name' => 'Ahmad Fulan',
                'password' => Hash::make('password123'),
            ]
        );

        if (RgCategory::count() === 0) {
            $data = [
                [
                    'name' => 'Kuliah',
                    'slug' => 'kuliah',
                    'subtitle' => 'Pastikan harimu produktif di kampus',
                    'icon' => 'graduation-cap',
                    'departure_time' => '08:00',
                    'is_full_width' => false,
                    'items' => [
                        ['Laptop', true, true], ['Kunci Motor', true, true], ['Dompet', true, true],
                        ['Charger', false, true], ['Kunci Kost/Rumah', true, true], ['Buku Catatan', false, false],
                        ['Botol Minum', true, false], ['Laporan Praktikum', true, true], ['KTM', true, true],
                    ],
                ],
                [
                    'name' => 'Kerja',
                    'slug' => 'kerja',
                    'subtitle' => 'Pastikan harimu produktif di kantor',
                    'icon' => 'briefcase',
                    'departure_time' => '08:30',
                    'is_full_width' => false,
                    'items' => [
                        ['Laptop', true, true], ['Flashdisk atau hard disk', true, false], ['Charger', true, true],
                        ['Dompet', true, true], ['ATK', false, false], ['Buku Catatan', false, false],
                        ['ID Card Kantor', true, true], ['Headset', true, false], ['Tumbler', false, false],
                    ],
                ],
                [
                    'name' => 'Traveling',
                    'slug' => 'traveling',
                    'subtitle' => 'Siapkan diri untuk petualangan terbaik',
                    'icon' => 'plane',
                    'departure_time' => '06:00',
                    'is_full_width' => false,
                    'items' => [
                        ['Koper', true, true], ['Tiket Perjalanan', true, true], ['Pakaian', true, true],
                        ['Kamera', true, false], ['Perlengkapan Mandi', true, false], ['Charger', true, true],
                        ['Dompet', true, true], ['Kartu Identitas', true, true], ['Obat Pribadi', true, true],
                    ],
                ],
                [
                    'name' => 'Belanja',
                    'slug' => 'belanja',
                    'subtitle' => 'Siap belanja tanpa takut kelupaan',
                    'icon' => 'shopping-cart',
                    'departure_time' => null,
                    'is_full_width' => false,
                    'items' => [
                        ['Dompet', true, true], ['Daftar belanja', true, true], ['Tas Belanja', true, false],
                        ['Kartu Member', true, false], ['Hp', true, true], ['Identitas Diri', false, false],
                        ['Uang Tunai', true, true], ['Kunci Motor', true, true], ['Voucher Belanja', false, false],
                    ],
                ],
                [
                    'name' => 'Gym',
                    'slug' => 'gym',
                    'subtitle' => 'Siap latihan tanpa takut kelupaan',
                    'icon' => 'dumbbell',
                    'departure_time' => '17:00',
                    'is_full_width' => true,
                    'items' => [
                        ['Handuk muka', false, false], ['Tas', false, false], ['TWS', true, false],
                        ['Tumbler', true, true], ['Sepatu', true, true], ['Suplemen', false, false],
                        ['Pakaian Olahraga', true, true], ['Kartu Member Gym', true, true], ['Kunci Loker', true, false],
                    ],
                ],
            ];

            foreach ($data as $catData) {
                $items = $catData['items'];
                unset($catData['items']);
                $category = RgCategory::create($catData);

                foreach ($items as [$itemName, $checked, $essential]) {
                    RgItem::create([
                        'category_id' => $category->id,
                        'name' => $itemName,
                        'is_checked' => $checked,
                        'is_essential' => $essential,
                    ]);
                }
            }

            $sampleHistories = [
                ['kuliah', Carbon::now('Asia/Jakarta')->subDays(0)->toDateString()],
                ['kerja', Carbon::now('Asia/Jakarta')->subDays(1)->toDateString()],
                ['traveling', Carbon::now('Asia/Jakarta')->subDays(2)->toDateString()],
                ['gym', Carbon::now('Asia/Jakarta')->subDays(3)->toDateString()],
                ['belanja', Carbon::now('Asia/Jakarta')->subDays(4)->toDateString()],
            ];

            foreach ($sampleHistories as [$slug, $date]) {
                $cat = RgCategory::where('slug', $slug)->first();
                if ($cat) {
                    RgHistory::create([
                        'category_id' => $cat->id,
                        'category_name' => $cat->name,
                        'category_icon' => $cat->icon,
                        'checked_count' => 9,
                        'total_count' => 9,
                        'is_complete' => true,
                        'completed_at' => $date,
                    ]);
                }
            }

            foreach (['Laptop', 'Charger', 'KTM', 'Tumbler'] as $kw) {
                RgSearchLog::create(['keyword' => $kw]);
            }
        }
    }

    // ==================== AUTENTIKASI ====================

    public function landing()
    {
        $this->ensureSeeded();
        $categoryCount = RgCategory::count();
        return view('readygo.landing', compact('categoryCount'));
    }

    public function login()
    {
        $this->ensureSeeded();
        if (Auth::check()) {
            return redirect()->route('rg.home');
        }
        return view('readygo.login');
    }

    public function doLogin(Request $request)
    {
        $this->ensureSeeded();
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, true)) {
            $request->session()->regenerate();
            return redirect()->route('rg.home');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak cocok.',
        ])->withInput($request->only('email'));
    }

    public function doRegister(Request $request)
    {
        $this->ensureSeeded();
        $validated = $request->validate([
            'name' => 'required|string|max:60',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.unique' => 'Email ini sudah terdaftar, silakan masuk.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('rg.home');
    }

    public function demoLogin(Request $request)
    {
        $this->ensureSeeded();
        $demoUser = User::where('email', 'fulan@readygo.id')->first();
        if ($demoUser) {
            Auth::login($demoUser, true);
            $request->session()->regenerate();
        }
        return redirect()->route('rg.home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('rg.landing');
    }

    // ==================== DASHBOARD & KATEGORI ====================

    public function home()
    {
        $this->ensureSeeded();
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $categories = RgCategory::with('items')->orderBy('id')->get();
        $userName = Auth::user()->name;
        $parts = explode(' ', trim($userName));
        $shortName = count($parts) > 1 ? $parts[1] : $parts[0];

        $inProgressCategories = $categories->filter(function ($cat) {
            $total = $cat->items->count();
            $checked = $cat->items->where('is_checked', true)->count();
            return $total > 0 && $checked < $total;
        })->values();

        // Ambil item belum dicek secara bergantian lintas kategori (prioritas WAJIB dulu)
        $byCat = RgItem::with('category')
            ->where('is_checked', false)
            ->orderByDesc('is_essential')
            ->orderBy('id')
            ->get()
            ->filter(fn($i) => $i->category !== null)
            ->groupBy('category_id')
            ->map(fn($group) => $group->values())
            ->values();

        $uncheckedEssentials = collect();
        $round = 0;
        while ($uncheckedEssentials->count() < 6 && $byCat->count() > 0) {
            $added = false;
            foreach ($byCat as $group) {
                $item = $group->get($round);
                if ($item) {
                    $uncheckedEssentials->push($item);
                    $added = true;
                    if ($uncheckedEssentials->count() >= 6) {
                        break;
                    }
                }
            }
            if (!$added) {
                break;
            }
            $round++;
        }

        $totalItems = RgItem::count();
        $totalChecked = RgItem::where('is_checked', true)->count();
        $readinessPct = $totalItems > 0 ? (int) round(($totalChecked / $totalItems) * 100) : 0;
        $uncheckedEssentialTotal = RgItem::where('is_checked', false)->where('is_essential', true)->count();

        // Cari jadwal keberangkatan terdekat (prioritaskan kategori yang belum 100%)
        $nowTime = Carbon::now('Asia/Jakarta')->format('H:i');
        $scheduled = $categories->filter(fn($c) => !empty($c->departure_time))->sortBy('departure_time');
        $nextDeparture = $scheduled->first(fn($c) => $c->departure_time >= $nowTime && $c->items->where('is_checked', false)->count() > 0)
            ?? $scheduled->first(fn($c) => $c->departure_time >= $nowTime)
            ?? $scheduled->first();

        $recentHistories = RgHistory::latest('completed_at')->latest('id')->take(3)->get();

        return view('readygo.home', compact(
            'categories',
            'userName',
            'shortName',
            'inProgressCategories',
            'uncheckedEssentials',
            'totalItems',
            'totalChecked',
            'readinessPct',
            'uncheckedEssentialTotal',
            'nextDeparture',
            'recentHistories'
        ));
    }

    public function storeCategory(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $request->validate([
            'name' => 'required|string|max:50',
            'subtitle' => 'nullable|string|max:120',
            'icon' => 'required|string|max:40',
            'departure_time' => 'nullable|string|max:10',
            'template_slug' => 'nullable|string',
        ]);

        $baseSlug = Str::slug($request->name);
        $slug = $baseSlug;
        $counter = 1;
        while (RgCategory::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $category = RgCategory::create([
            'name' => $request->name,
            'slug' => $slug,
            'subtitle' => $request->subtitle ?: 'Persiapan khusus untuk aktivitas ' . $request->name,
            'icon' => $request->icon,
            'departure_time' => $request->departure_time,
            'is_full_width' => false,
            'is_custom' => true,
        ]);

        if ($request->filled('template_slug')) {
            $source = RgCategory::with('items')->where('slug', $request->template_slug)->first();
            if ($source) {
                foreach ($source->items as $item) {
                    RgItem::create([
                        'category_id' => $category->id,
                        'name' => $item->name,
                        'is_checked' => false,
                        'is_essential' => $item->is_essential,
                    ]);
                }
            }
        } else {
            foreach ([['Dompet', true], ['Hp', true], ['Charger', true], ['Kunci', true]] as [$defName, $ess]) {
                RgItem::create([
                    'category_id' => $category->id,
                    'name' => $defName,
                    'is_checked' => false,
                    'is_essential' => $ess,
                ]);
            }
        }

        return redirect()->route('rg.checklist', $category->slug);
    }

    public function updateCategory(Request $request, string $slug)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $category = RgCategory::where('slug', $slug)->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:50',
            'subtitle' => 'nullable|string|max:120',
            'icon' => 'required|string|max:40',
            'departure_time' => 'nullable|string|max:10',
        ]);

        $newSlug = $category->slug;
        if ($category->name !== $request->name) {
            $baseSlug = Str::slug($request->name);
            $newSlug = $baseSlug;
            $counter = 1;
            while (RgCategory::where('slug', $newSlug)->where('id', '!=', $category->id)->exists()) {
                $newSlug = $baseSlug . '-' . $counter++;
            }
        }

        $category->update([
            'name' => $request->name,
            'slug' => $newSlug,
            'subtitle' => $request->subtitle ?: 'Persiapan khusus untuk aktivitas ' . $request->name,
            'icon' => $request->icon,
            'departure_time' => $request->departure_time ?: null,
        ]);

        return redirect()->route('rg.checklist', $category->slug)->with('success', 'Aktivitas berhasil diperbarui!');
    }

    public function destroyCategory(string $slug)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (RgCategory::count() <= 1) {
            return back()->with('error', 'Minimal harus tersisa 1 kategori aktivitas.');
        }

        $category = RgCategory::where('slug', $slug)->firstOrFail();
        $category->delete();

        return redirect()->route('rg.home');
    }

    // ==================== CHECKLIST & CRUD BARANG ====================

    public function checklist(string $slug)
    {
        $this->ensureSeeded();
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $category = RgCategory::with(['items' => function ($q) {
            $q->orderByDesc('is_essential')->orderBy('id');
        }])->where('slug', $slug)->firstOrFail();

        return view('readygo.checklist', compact('category'));
    }

    public function updateDeparture(Request $request, string $slug)
    {
        $category = RgCategory::where('slug', $slug)->firstOrFail();
        $category->update(['departure_time' => $request->input('departure_time') ?: null]);
        return back();
    }

    public function toggleItem(string $slug, RgItem $item)
    {
        $item->update(['is_checked' => !$item->is_checked]);
        return $this->checklistJsonState($slug, $item);
    }

    public function toggleEssential(string $slug, RgItem $item)
    {
        $item->update(['is_essential' => !$item->is_essential]);
        return $this->checklistJsonState($slug, $item);
    }

    private function checklistJsonState(string $slug, RgItem $item)
    {
        $category = RgCategory::with('items')->where('slug', $slug)->firstOrFail();
        $unchecked = $category->items->where('is_checked', false);

        return response()->json([
            'checked' => $item->is_checked,
            'is_essential' => $item->is_essential,
            'checked_count' => $category->items->where('is_checked', true)->count(),
            'total_count' => $category->items->count(),
            'unchecked_items' => $unchecked->map(fn($i) => [
                'name' => $i->name,
                'is_essential' => $i->is_essential,
            ])->values(),
        ]);
    }

    public function storeItem(Request $request, string $slug)
    {
        $request->validate(['name' => 'required|string|max:100']);
        $category = RgCategory::where('slug', $slug)->firstOrFail();

        RgItem::create([
            'category_id' => $category->id,
            'name' => $request->name,
            'is_checked' => false,
            'is_essential' => $request->boolean('is_essential'),
        ]);

        return back();
    }

    public function updateItem(Request $request, string $slug, RgItem $item)
    {
        $request->validate(['name' => 'required|string|max:100']);
        $item->update(['name' => trim($request->name)]);

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $item->id,
                'name' => $item->name,
            ]);
        }

        return back();
    }

    public function addBundle(Request $request, string $slug)
    {
        $category = RgCategory::with('items')->where('slug', $slug)->firstOrFail();
        $bundles = [
            'hujan' => [
                ['Jas Hujan', true],
                ['Payung Lipat', false],
                ['Kantong Anti-Air', false],
            ],
            'menginap' => [
                ['Pakaian Ganti', true],
                ['Sikat & Pasta Gigi', false],
                ['Powerbank', true],
            ],
            'presentasi' => [
                ['Adapter HDMI / VGA', true],
                ['Flashdisk Cadangan', true],
                ['Pulpen & Catatan', false],
            ],
        ];

        $selected = $bundles[$request->input('bundle')] ?? [];
        $existingNames = $category->items->pluck('name')->map(fn($n) => strtolower($n))->toArray();

        foreach ($selected as [$itemName, $essential]) {
            if (!in_array(strtolower($itemName), $existingNames)) {
                RgItem::create([
                    'category_id' => $category->id,
                    'name' => $itemName,
                    'is_checked' => false,
                    'is_essential' => $essential,
                ]);
            }
        }

        return back();
    }

    public function destroyItem(string $slug, RgItem $item)
    {
        $item->delete();
        return back();
    }

    public function resetChecklist(string $slug)
    {
        $category = RgCategory::where('slug', $slug)->firstOrFail();
        $category->items()->update(['is_checked' => false]);
        return back();
    }

    public function completeChecklist(string $slug)
    {
        $category = RgCategory::with('items')->where('slug', $slug)->firstOrFail();
        $total = $category->items->count();
        $checked = $category->items->where('is_checked', true)->count();

        $history = RgHistory::create([
            'category_id' => $category->id,
            'category_name' => $category->name,
            'category_icon' => $category->icon,
            'checked_count' => $checked,
            'total_count' => $total,
            'is_complete' => $checked === $total,
            'completed_at' => Carbon::now('Asia/Jakarta')->toDateString(),
        ]);

        return redirect()->route('rg.success', $history->id);
    }

    public function success(RgHistory $history)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        return view('readygo.success', compact('history'));
    }

    // ==================== PENCARIAN, RIWAYAT & PROFIL ====================

    public function search(Request $request)
    {
        $this->ensureSeeded();
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $q = trim($request->input('q', ''));
        if ($q !== '') {
            RgSearchLog::firstOrCreate(['keyword' => $q]);
        }

        $allItems = RgItem::with('category')
            ->orderByDesc('is_essential')
            ->orderBy('name')
            ->get()
            ->filter(fn($i) => $i->category !== null)
            ->values();

        $categories = RgCategory::orderBy('id')->get();
        $logs = RgSearchLog::latest()->take(6)->get();
        $quickTags = [
            'Laptop', 'Charger', 'Dompet', 'KTM',
            'Kunci Kost/Rumah', 'Tumbler', 'Tiket Perjalanan', 'Flashdisk',
        ];

        $uncheckedEssentialCount = $allItems->where('is_checked', false)->where('is_essential', true)->count();

        // Kelompokkan item bernama sama lintas kategori untuk toggle "Kelompokkan"
        $groupedItems = $allItems
            ->groupBy(fn($item) => strtolower(trim($item->name)))
            ->map(function ($group) {
                $first = $group->first();
                return [
                    'name' => $first->name,
                    'is_essential' => $group->contains('is_essential', true),
                    'item_ids' => $group->pluck('id')->values()->all(),
                    'items' => $group->values(),
                ];
            })
            ->sortBy([
                ['is_essential', 'desc'],
                ['name', 'asc'],
            ])
            ->values();

        return view('readygo.search', compact(
            'q',
            'allItems',
            'groupedItems',
            'categories',
            'logs',
            'quickTags',
            'uncheckedEssentialCount'
        ));
    }

    public function deleteSearchLog($id = null)
    {
        if ($id) {
            RgSearchLog::where('id', $id)->delete();
        } else {
            RgSearchLog::truncate();
        }
        return back();
    }

    public function history(Request $request)
    {
        $this->ensureSeeded();
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $filter = $request->input('filter', 'semua');
        $sort = $request->input('sort', 'terbaru');
        $categories = RgCategory::orderBy('id')->get();

        $query = RgHistory::with('category.items');
        if ($sort === 'terlama') {
            $query->orderBy('completed_at', 'asc')->orderBy('id', 'asc');
        } else {
            $query->latest('completed_at')->latest('id');
        }

        if ($filter === 'selesai') {
            $query->where('is_complete', true);
        } elseif ($filter === 'belum') {
            $query->where('is_complete', false);
        } elseif ($filter !== 'semua') {
            $query->whereRaw('LOWER(category_name) = ?', [strtolower($filter)]);
        }

        $histories = $query->get();
        $allHistories = RgHistory::all();
        $totalSessions = $allHistories->count();
        $completeSessions = $allHistories->where('is_complete', true)->count();
        $incompleteSessions = $allHistories->where('is_complete', false)->count();
        $avgReadinessPct = $totalSessions > 0
            ? (int) round($allHistories->avg(fn($h) => $h->total_count > 0 ? ($h->checked_count / $h->total_count) * 100 : 0))
            : 0;

        return view('readygo.history', compact(
            'histories',
            'filter',
            'sort',
            'categories',
            'totalSessions',
            'completeSessions',
            'incompleteSessions',
            'avgReadinessPct'
        ));
    }

    public function reuseHistory(RgHistory $history)
    {
        $category = RgCategory::findOrFail($history->category_id);
        $category->items()->update(['is_checked' => false]);
        return redirect()->route('rg.checklist', $category->slug);
    }

    public function destroyHistory(RgHistory $history)
    {
        $history->delete();
        return back();
    }

    public function profile()
    {
        $this->ensureSeeded();
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $completedCount = RgHistory::where('is_complete', true)->count();
        $totalHistoryCount = RgHistory::count();
        $completionRate = $totalHistoryCount > 0 ? (int) round(($completedCount / $totalHistoryCount) * 100) : 0;

        $activeDates = RgHistory::pluck('completed_at')
            ->filter()
            ->map(fn($d) => Carbon::parse($d, 'Asia/Jakarta')->toDateString())
            ->unique()
            ->sortDesc()
            ->values();
        $activeDays = $activeDates->count();

        // Hitung streak hari beruntun aktif (dimulai dari hari ini atau kemarin)
        $streakDays = 0;
        $cursor = Carbon::now('Asia/Jakarta')->startOfDay();
        if (!$activeDates->contains($cursor->toDateString())) {
            $cursor->subDay();
        }
        while ($activeDates->contains($cursor->toDateString())) {
            $streakDays++;
            $cursor->subDay();
        }

        // Kategori paling sering diselesaikan
        $topCategoryRow = RgHistory::selectRaw('category_name, COUNT(*) as total')
            ->groupBy('category_name')
            ->orderByDesc('total')
            ->first();
        $topCategoryName = $topCategoryRow->category_name ?? '-';
        $topCategoryCount = (int) ($topCategoryRow->total ?? 0);

        // Hitung distribusi aktivitas 7 hari terakhir dengan skala proporsional akurat
        $dayLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        $rawDays = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now('Asia/Jakarta')->subDays($i);
            $rawDays[] = [
                'label' => $dayLabels[$date->dayOfWeekIso - 1],
                'fullDate' => $date->locale('id')->translatedFormat('d M Y'),
                'count' => RgHistory::whereDate('completed_at', $date->toDateString())->count(),
                'isToday' => $i === 0,
            ];
        }
        $maxDayCount = max(1, collect($rawDays)->max('count'));
        $weeklyTotal = collect($rawDays)->sum('count');
        $avgPerDay = round($weeklyTotal / 7, 1);

        $weeklyBars = collect($rawDays)->map(function ($d) use ($maxDayCount) {
            $d['pct'] = $d['count'] > 0
                ? max(22, (int) round(($d['count'] / $maxDayCount) * 100))
                : 8;
            return $d;
        })->all();

        // Analitik barang lintas kategori & prioritas dari RgItem
        $allItems = RgItem::with('category')->get();
        $totalItems = $allItems->count();
        $checkedItems = $allItems->where('is_checked', true)->count();
        $readinessPct = $totalItems > 0 ? (int) round(($checkedItems / $totalItems) * 100) : 0;
        $uncheckedEssentialsCount = $allItems->where('is_checked', false)->where('is_essential', true)->count();

        $frequentItems = $allItems
            ->groupBy(fn($item) => strtolower(trim($item->name)))
            ->map(function ($group) {
                $first = $group->first();
                $catNames = $group->pluck('category.name')->filter()->unique()->values();
                return [
                    'name' => $first->name,
                    'count' => $catNames->count(),
                    'categories' => $catNames->implode(', '),
                    'is_essential' => $group->contains('is_essential', true),
                    'unchecked_count' => $group->where('is_checked', false)->count(),
                ];
            })
            ->sortBy([
                ['is_essential', 'desc'],
                ['unchecked_count', 'desc'],
                ['count', 'desc'],
            ])
            ->take(4)
            ->values();

        return view('readygo.profile', compact(
            'user',
            'completedCount',
            'totalHistoryCount',
            'completionRate',
            'activeDays',
            'streakDays',
            'topCategoryName',
            'topCategoryCount',
            'weeklyBars',
            'weeklyTotal',
            'avgPerDay',
            'totalItems',
            'checkedItems',
            'readinessPct',
            'uncheckedEssentialsCount',
            'frequentItems'
        ));
    }

    public function updateProfile(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $validated = $request->validate([
            'name' => 'required|string|max:60',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}