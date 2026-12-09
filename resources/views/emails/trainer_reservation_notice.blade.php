<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>新規予約通知</title>
</head>

<body style="font-family: sans-serif; line-height: 1.6; color: #333; background-color: #f9fafb; padding: 20px;">
    <div
        style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; padding: 32px; border: 1px solid #e5e7eb;">
        <h2 style="color: #0d9488; margin-top: 0;">新規セッション予約が入りました</h2>

        <p>{{ $reservation->trainer->name }} 様</p>
        <p>以下の内容で新しい予約を受け付けました。</p>

        <table style="width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 14px;">
            <tr>
                <th
                    style="text-align: left; padding: 10px; border-bottom: 1px solid #e5e7eb; width: 30%; color: #6b7280;">
                    予約者名</th>
                <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;">{{ $reservation->name }} 様</td>
            </tr>
            <tr>
                <th style="text-align: left; padding: 10px; border-bottom: 1px solid #e5e7eb; color: #6b7280;">連絡先メール
                </th>
                <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;">{{ $reservation->email }}</td>
            </tr>
            <tr>
                <th style="text-align: left; padding: 10px; border-bottom: 1px solid #e5e7eb; color: #6b7280;">予約日時</th>
                <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;">
                    {{ \Carbon\Carbon::parse($reservation->reserved_at)->format('Y年m月d日 H:i') }}〜（{{ $reservation->trainer->duration }}分）
                </td>
            </tr>
            @if ($reservation->note)
                <tr>
                    <th style="text-align: left; padding: 10px; border-bottom: 1px solid #e5e7eb; color: #6b7280;">
                        ご要望・備考</th>
                    <td style="padding: 10px; border-bottom: 1px solid #e5e7eb;">{{ $reservation->note }}</td>
                </tr>
            @endif
        </table>

        <p style="margin-top: 24px;">
            <a href="{{ route('reservations.show', $reservation) }}"
                style="display: inline-block; padding: 12px 24px; background-color: #0d9488; color: #ffffff; text-decoration: none; border-radius: 6px; font-weight: bold;">
                予約詳細を確認する
            </a>
        </p>

        <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 28px 0;">
        <p style="font-size: 12px; color: #9ca3af;">※本メールは Fit Match システムより自動送信されています。</p>
    </div>
</body>

</html>
