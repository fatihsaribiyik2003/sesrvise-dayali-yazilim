<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yeni Başvuru Alındı</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; }
        h2 { color: #003DA0; border-bottom: 2px solid #003DA0; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #eee; }
        th { width: 45%; color: #555; background-color: #f9f9f9; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Yeni Başvuru Detayları</h2>
        <p>Aşağıdaki bilgilerle yeni bir IkuToys başvurusu alınmıştır:</p>
        
        <table>
            <tr><th>Referans Adı</th><td>{{ $application->data->reference_name ?? '-' }}</td></tr>
            <tr><th>Ad Soyad</th><td>{{ $application->name }} {{ $application->surname }}</td></tr>
            <tr><th>E-Posta</th><td>{{ $application->email }}</td></tr>
            <tr><th>Telefon</th><td>{{ $application->phone }}</td></tr>
            <tr><th>Doğum Tarihi</th><td>{{ $application->data->birth_date ?? '-' }}</td></tr>
            <tr><th>Doğum Yeri</th><td>{{ $application->data->birth_place ?? '-' }}</td></tr>
            <tr><th>Baba Adı</th><td>{{ $application->data->father_name ?? '-' }}</td></tr>
            <tr><th>Anne Adı</th><td>{{ $application->data->mother_name ?? '-' }}</td></tr>
            <tr><th>Cinsiyet</th><td>{{ $application->data->gender ?? '-' }}</td></tr>
            <tr><th>Vatandaşlık Durumu</th><td>{{ $application->data->citizenship_status ?? '-' }}</td></tr>
            <tr><th>Uyruk</th><td>{{ $application->data->nationality ?? '-' }}</td></tr>
            <tr><th>Pasaport Numarası</th><td>{{ $application->data->passport_number ?? '-' }}</td></tr>
            <tr><th>Adres</th><td>{{ $application->data->full_address ?? '-' }}</td></tr>
            <tr><th>Mezuniyet Tarihi</th><td>{{ $application->data->graduation_date ?? '-' }}</td></tr>
            <tr><th>Mezun Olunan Okul</th><td>{{ $application->data->graduated_school ?? '-' }}</td></tr>
            <tr><th>Okulun Şehri/Ülkesi</th><td>{{ $application->data->school_location ?? '-' }}</td></tr>
            <tr><th>Mezuniyet Not Ortalaması (GPA)</th><td>{{ $application->data->graduation_gpa ?? '-' }}</td></tr>
            <tr><th>Talep Edilen Derece</th><td>{{ $application->data->interested_degree ?? '-' }}</td></tr>
            <tr><th>1. Tercih Edilen Üniversite</th><td>{{ $application->data->preferred_university_1 ?? '-' }}</td></tr>
            <tr><th>2. Tercih Edilen Üniversite</th><td>{{ $application->data->preferred_university_2 ?? '-' }}</td></tr>
            <tr><th>Tercih Edilen Program</th><td>{{ $application->data->preferred_program ?? '-' }}</td></tr>
            <tr><th>Tercih Edilen Dil</th><td>{{ $application->data->preferred_language ?? '-' }}</td></tr>
        </table>
        
        <p style="margin-top: 20px; font-size: 0.9em; color: #777;">
            * Başvuru sahibi tarafından yüklenen belgeler (Fotoğraf, Pasaport, Diploma, Transkript) e-postanın ekinde gönderilmiştir.
        </p>
    </div>
</body>
</html>
