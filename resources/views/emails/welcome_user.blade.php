<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>Fit Match へようこそ</title>
</head>

<body style="font-family: sans-serif; line-height: 1.6; color: #333; background-color: #f9fafb; padding: 20px;">
    <div
        style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; padding: 32px; border: 1px solid #e5e7eb;">
        <h2 style="color: #0d9488; margin-top: 0;">Fit Match へようこそ！</h2>

        <p>{{ $user->name }} 様</p>
        <p>Fit Match への会員登録が完了しました。ご利用ありがとうございます。</p>

        @if ($user->isTrainer())
            <p>
                現在「<strong>トレーナー</strong>」アカウントとして登録されています。<br>
                まずはトレーナープロフィールを作成して、セッションの予約受付を始めましょう。
            </p>
            <p style="margin-top: 24px;">
                <a href="{{ route('trainers.create') }}"
                    style="display: inline-block; padding: 12px 24px; background-color: #0d9488; color: #ffffff; text-decoration: none; border-radius: 6px; font-weight: bold;">
                    トレーナープロフィールを作成する
                </a>
            </p>
        @else
            <p>
                エリアや予算、目的からあなたにぴったりのパーソナルトレーナーを探して、空き枠からそのままオンライン予約が可能です。
            </p>
            <p style="margin-top: 24px;">
                <a href="{{ route('trainers.index') }}"
                    style="display: inline-block; padding: 12px 24px; background-color: #0d9488; color: #ffffff; text-decoration: none; border-radius: 6px; font-weight: bold;">
                    パーソナルトレーナーを探す
                </a>
            </p>
        @endif

        <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 28px 0;">
        <p style="font-size: 12px; color: #9ca3af;">※本メールは Fit Match システムより自動送信されています。</p>
    </div>
</body>

</html>
