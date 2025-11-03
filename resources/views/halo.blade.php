<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pengantar Laravel Blade</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Selamat Datang di Laravel Blade Template</h1>
        <p>
            Blade adalah template engine bawaan Laravel yang memudahkan pembuatan tampilan dinamis dengan sintaks yang sederhana dan bersih.
        </p>
        <ul>
            <li>Mendukung pewarisan layout</li>
            <li>Mudah digunakan untuk menampilkan data dari controller</li>
            <li>Menyediakan fitur seperti loops, if-else, dan komponen</li>
        </ul>
        <p>
            Contoh sintaks Blade:
        </p>
        <pre>
            &lt;h1&gt;Halo, {{ $nama }}
            @if($status)
                &lt;p&gt;Status Anda aktif;
            @else
                &lt;p&gt;Status Anda tidak aktif;
            @endif 
        </pre>
    </div>
</body>
</html>