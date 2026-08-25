<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>شهادة إتمام</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <style>
        body {
            font-family: 'cairo', sans-serif; /* mPDF usually ships with DejaVu or we can use default */
            margin: 0;
            padding: 0;
            text-align: center;
            background-color: #ffffff;
            color: #333333;
        }
        
        .certificate-container {
            width: 100%;
            height: 100%;
            position: relative;
            background-color: #ffffff;
            background-image: url('data:image/svg+xml,%3Csvg width=\'100\' height=\'100\' viewBox=\'0 0 100 100\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath d=\'M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z\' fill=\'%234db8c8\' fill-opacity=\'0.03\' fill-rule=\'evenodd\'/%3E%3C/svg%3E');
        }

        .border-outer {
            position: absolute;
            top: 20px;
            bottom: 20px;
            left: 20px;
            right: 20px;
            border: 3px solid #06b6d4; /* primary */
        }

        .border-inner {
            position: absolute;
            top: 30px;
            bottom: 30px;
            left: 30px;
            right: 30px;
            border: 1px solid rgba(6, 182, 212, 0.4);
        }

        /* Decorative Corners */
        .corner { position: absolute; width: 60px; height: 60px; border-color: #0891b2; border-style: solid; }
        .corner-tl { top: 20px; left: 20px; border-width: 6px 0 0 6px; }
        .corner-tr { top: 20px; right: 20px; border-width: 6px 6px 0 0; }
        .corner-bl { bottom: 20px; left: 20px; border-width: 0 0 6px 6px; }
        .corner-br { bottom: 20px; right: 20px; border-width: 0 6px 6px 0; }

        .header {
            margin-top: 60px;
        }

        .brand-name {
            font-size: 28px;
            font-weight: bold;
            color: #1e293b;
        }

        .title {
            font-size: 50px;
            font-weight: bold;
            color: #06b6d4;
            margin: 10px 0;
        }

        .subtitle {
            font-size: 16px;
            color: #94a3b8;
            letter-spacing: 4px;
            text-transform: uppercase;
        }

        .body {
            margin-top: 40px;
        }

        .intro-text {
            font-size: 20px;
            color: #475569;
            margin-bottom: 20px;
        }

        .student-name {
            font-size: 40px;
            font-weight: bold;
            color: #1e293b;
            border-bottom: 3px solid rgba(6, 182, 212, 0.3);
            display: inline-block;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }

        .course-text {
            font-size: 18px;
            color: #475569;
            margin-bottom: 10px;
        }

        .course-name {
            font-size: 28px;
            font-weight: bold;
            color: #0891b2;
        }

        .footer {
            position: absolute;
            bottom: 60px;
            left: 60px;
            right: 60px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            text-align: center;
            vertical-align: bottom;
            width: 33%;
        }

        .signature {
            font-size: 24px;
            color: #1e293b;
            font-family: 'Courier New', Courier, monospace;
            opacity: 0.8;
            margin-bottom: 10px;
        }
        
        .line {
            width: 150px;
            border-bottom: 2px solid #cbd5e1;
            margin: 0 auto 10px auto;
        }

        .role-name {
            font-weight: bold;
            font-size: 16px;
            color: #1e293b;
            margin: 0;
        }
        
        .role-title {
            font-size: 12px;
            color: #64748b;
            margin: 0;
        }

        .badge-container {
            width: 100px;
            height: 100px;
            margin: 0 auto;
            background-color: #f59e0b;
            border-radius: 50%;
            border: 4px solid #fff;
            position: relative;
        }

        .badge-inner {
            width: 80px;
            height: 80px;
            border: 2px dashed #fef3c7;
            border-radius: 50%;
            margin: 8px auto;
            color: #fff;
            font-weight: bold;
            font-size: 12px;
            line-height: 80px;
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        <div class="border-outer"></div>
        <div class="border-inner"></div>
        
        <div class="corner corner-tl"></div>
        <div class="corner corner-tr"></div>
        <div class="corner corner-bl"></div>
        <div class="corner corner-br"></div>

        <div class="header">
            <div class="brand-name">{{ config('app.name', 'Masarat') }}</div>
            <div class="title">شهادة إتمام</div>
            <div class="subtitle">Certificate of Completion</div>
        </div>

        <div class="body">
            <div class="intro-text">يُشهد فريق منصة {{ config('app.name') }} التعليمية بأن الطالب / الطالبة</div>
            <div class="student-name">{{ $certificate->student->user->name ?? 'طالب غير محدد' }}</div>
            <div class="course-text">قد أتم بنجاح وبكفاءة عالية كافة متطلبات واختبارات الدورة التدريبية لمادة</div>
            <div class="course-name">"{{ $certificate->course->title ?? 'كورس غير محدد' }}"</div>
        </div>

        <div class="footer">
            <table>
                <tr>
                    <td>
                        <div class="signature">Masarat Edu</div>
                        <div class="line"></div>
                        <div class="role-name">إدارة المنصة</div>
                        <div class="role-title">تاريخ الإصدار: {{ $certificate->created_at->format('d/m/Y') }}</div>
                    </td>
                    <td>
                        <div class="badge-container">
                            <div class="badge-inner">MASARAT</div>
                        </div>
                    </td>
                    <td>
                        <div class="signature">{{ explode(' ', $certificate->course->teacher->name ?? '')[0] ?? 'T' }}. {{ explode(' ', $certificate->course->teacher->name ?? '')[1] ?? 'Teacher' }}</div>
                        <div class="line"></div>
                        <div class="role-name">أ. {{ $certificate->course->teacher->name ?? 'معلم الدورة' }}</div>
                        <div class="role-title">مقدم الدورة</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
