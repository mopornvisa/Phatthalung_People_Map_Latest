<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
</head>

<body style="font-family:'TH Sarabun New','Sarabun',sans-serif; font-size:14px; color:#0f172a;">

    <div style="text-align:center; font-size:24px; font-weight:bold; margin-bottom:4px;">
        รายงานข้อมูลทรัพยากรป่าไม้ จังหวัดพัทลุง
    </div>

    <div style="text-align:center; font-size:15px; margin-bottom:14px; color:#475569;">
        แสดงข้อมูลจำนวนป่าและพื้นที่ป่าไม้
    </div>

    <table style="width:100%; margin-bottom:14px; border-collapse:collapse;">
        <tr>
            <td style="padding:8px; background:#f8fbff; border:1px solid #dbe7f3;">
                <strong>วันที่ออกรายงาน:</strong> {{ $exportDate }} น.
            </td>
        </tr>
    </table>

    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr>
                <th style="border:1px solid #bfcddd; padding:8px; background:#cfe0f2;">ลำดับ</th>
                <th style="border:1px solid #bfcddd; padding:8px; background:#cfe0f2;">ชื่อป่า</th>
                <th style="border:1px solid #bfcddd; padding:8px; background:#cfe0f2;">จำนวนป่า</th>
                <th style="border:1px solid #bfcddd; padding:8px; background:#cfe0f2;">พื้นที่ป่าไม้ (ไร่)</th>
            </tr>
        </thead>

        <tbody>
            @php
                $sumCount = 0;
                $sumArea = 0;
            @endphp

            @forelse($rows as $index => $r)
                @php
                    $sumCount += $r->forest_count ?? 0;
                    $sumArea += $r->forest_area ?? 0;
                @endphp

                <tr>
                    <td style="border:1px solid #d5dfeb; padding:6px; text-align:center;">
                        {{ $index + 1 }}
                    </td>

                    <td style="border:1px solid #d5dfeb; padding:6px; font-weight:bold;">
                        {{ $r->forest_name }}
                    </td>

                    <td style="border:1px solid #d5dfeb; padding:6px; text-align:right; background:#edf4fb;">
                        {{ number_format($r->forest_count ?? 0) }}
                    </td>

                    <td style="border:1px solid #d5dfeb; padding:6px; text-align:right; background:#edf4fb;">
                        {{ number_format($r->forest_area ?? 0, 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center; border:1px solid #d5dfeb; padding:10px;">
                        ไม่พบข้อมูล
                    </td>
                </tr>
            @endforelse

            @if(count($rows) > 0)
                <tr style="background:#eaf2fb; font-weight:bold;">
                    <td colspan="2" style="border:1px solid #bfcddd; padding:8px; text-align:right;">
                        รวมทั้งหมด
                    </td>
                    <td style="border:1px solid #bfcddd; padding:8px; text-align:right;">
                        {{ number_format($sumCount) }}
                    </td>
                    <td style="border:1px solid #bfcddd; padding:8px; text-align:right;">
                        {{ number_format($sumArea, 2) }}
                    </td>
                </tr>
            @endif
        </tbody>
    </table>

</body>
</html>