<!doctype html>
<html lang="th">

<head>
    <meta charset="utf-8">
    <title>ระบบบันทึกข้อมูลสมาชิก</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css" rel="stylesheet">

    <style>
        html {
            font-size: 90%;
        }

        body.container {
            max-width: 960px;
            margin-inline: auto;
            padding-inline: 1rem;
        }

        .img-ava {
            width: 64px;
            height: 64px;
            object-fit: cover;
            border-radius: 8px;
        }

        nav ul {
            gap: .5rem;
        }

        footer {
            text-align: center;
            padding: .75rem;
            font-size: .9rem;
            color: #666;
            border-top: 1px solid #ddd;
            margin-top: 2rem;
        }

        .mt-5 {
            margin-top: 2rem;
        }
    </style>
</head>

<body class="container">
    <div class="mb-2">
        <nav>
            <ul>
                <li><strong>ระบบบันทึกข้อมูลสมาชิก</strong></li>
            </ul>
            <ul>
                <li><a href="{{ route('members.index') }}">รายการ</a></li>
                <li><a href="{{ route('members.create') }}">เพิ่มสมาชิก</a></li>
                <li><a href="{{ route('members.age_report') }}">รายงานอายุ</a></li>
            </ul>
        </nav>
    </div>

    <hr>

    @if (session('ok'))
        <mark>{{ session('ok') }}</mark>
    @endif

    <div class="container mt-5">
        @yield('content')
    </div>

    <footer>
        จัดทำโดย นายธนบัตร วงศรีแก้ว
    </footer>
</body>

</html>
