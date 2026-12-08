<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class PpmPovertyController extends Controller
{
   public function index(Request $request)
{
    $year = (string) $request->query('year', '2569');

    $maxYear = (int) date('Y') + 543;

    if (
        $year !== 'all' &&
        (
            !preg_match('/^25[0-9]{2}$/', $year) ||
            (int) $year < 2564 ||
            (int) $year > $maxYear
        )
    ) {
        $year = '2569';
    }

    $mode = $request->query('mode', 'demo');

    if (!in_array($mode, ['demo', 'live'], true)) {
        $mode = 'demo';
    }

    $error = '';

    $keys = [
        'family_count',
        'person_count',
        'very_hard_count',
        'hard_count',
        'good_count',
        'fair_count',
    ];

    $cards = array_fill_keys($keys, null);
    $items = [];

    if ($mode === 'live') {
        $response = $this->summary(
            Request::create('/ppm/poverty/data', 'GET', [
                'year' => $year,
            ])
        );

        $payload = $response->getData(true);

        if (!empty($payload['success'])) {
            $cards = array_merge(
                $cards,
                $payload['cards'] ?? []
            );

            $items = $payload['items'] ?? [];
        } else {
            $error = $payload['message']
                ?? 'ไม่สามารถดึงข้อมูล PPPConnext ได้';
        }
    }

    return view('ppm-poverty', compact(
        'year',
        'mode',
        'error',
        'cards',
        'items'
    ));
}
    public function summary(Request $request)
    {
        // Aggregate-only endpoint. No household names, IDs, or addresses.
        $year = (string) $request->query('year', '2569');
        $maxYear = (int) date('Y') + 543;
        if ($year !== 'all' && (!preg_match('/^25[0-9]{2}$/', $year) || (int) $year < 2564 || (int) $year > $maxYear)) {
            return response()->json(['success' => false, 'message' => 'ปีข้อมูลไม่ถูกต้อง'], 422);
        }

        $token = (string) config('services.pppconnext.token', '');
        $base = rtrim((string) config('services.pppconnext.base_url', ''), '/');
        if ($token === '' || $base === '' || !preg_match('~^https?://~i', $base)) {
            return response()->json(['success' => false, 'message' => 'ยังไม่ได้ตั้งค่าการเชื่อมต่อ PPPConnext'], 503);
        }

        try {
            $payload = Cache::remember('ppm:pppconnext:poverty:93:' . $year, now()->addMinutes(15), function () use ($base, $token, $year) {
                $response = Http::withToken($token)->acceptJson()->timeout(30)->get(
                    $base . '/api/open/report-family/summary.php',
                    ['province_code' => '93', 'year' => $year]
                );
                $response->throw();
                return $response->json();
            });
            if (!is_array($payload) || empty($payload['success']) || !is_array($payload['data'] ?? null)) {
                return response()->json(['success' => false, 'message' => 'ระบบกลางไม่ส่งข้อมูลรายงานที่ถูกต้อง'], 502);
            }
            $data = $payload['data'];
            $keys = ['family_count', 'person_count', 'very_hard_count', 'hard_count', 'good_count', 'fair_count'];
            $cards = [];
            foreach ($keys as $key) {
                $value = $data['cards'][$key] ?? null;
                $cards[$key] = is_numeric($value) ? (int) $value : null;
            }
            $items = [];
            foreach (($data['items'] ?? []) as $item) {
                if (!is_array($item)) continue;
                $row = ['district_name' => (string) ($item['district_name'] ?? '')];
                foreach ($keys as $key) {
                    $value = $item[$key] ?? null;
                    $row[$key] = is_numeric($value) ? (int) $value : null;
                }
                $items[] = $row;
            }
            return response()->json(['success' => true, 'year' => $year, 'cards' => $cards, 'items' => $items]);
        } catch (Throwable $e) {
            report($e);
            return response()->json(['success' => false, 'message' => 'ไม่สามารถเชื่อมต่อระบบกลางได้ในขณะนี้'], 502);
        }
    }
}
