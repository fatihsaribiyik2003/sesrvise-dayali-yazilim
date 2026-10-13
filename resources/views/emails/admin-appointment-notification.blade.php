<x-mail::message>
# Yeni Bir Randevu Talebi Alındı! 🎉

Sistem üzerinden yeni bir oyuncak onarım/tasarım randevusu oluşturuldu. Lütfen aşağıdaki bilgileri inceleyerek müşteri ile iletişime geçin.

## Müşteri Bilgileri
- **Ad Soyad:** {{ $application->name }} {{ $application->surname }}
- **Telefon:** {{ $application->phone }}
- **E-Posta:** {{ $application->email }}

## Randevu & Talep Detayları
- **Hizmet Türü:** {{ match($application->data['service_type'] ?? '') { 'repair' => 'Oyuncak Tamiri (Hastane)', 'new_sewing' => 'Özel Tasarım / Sıfırdan Dikim', 'personalization' => 'Kişiselleştirme', 'corporate' => 'Kurumsal Toplu Sipariş', default => 'Bilinmiyor' } }}
- **Randevu Tarihi:** {{ isset($application->data['appointment_date']) ? \Carbon\Carbon::parse($application->data['appointment_date'])->format('d.m.Y') : 'Belirtilmedi' }}
- **Randevu Saati:** {{ $application->data['appointment_time'] ?? 'Belirtilmedi' }}

@if(isset($application->data['damage_detail']))
- **Hasar Detayı:** {{ $application->data['damage_detail'] }}
@endif

@if(isset($application->data['fabric_preference']))
- **Kumaş Tercihi:** {{ $application->data['fabric_preference'] }}
@endif

@if(isset($application->data['character_type']))
- **Karakter Tipi:** {{ $application->data['character_type'] }}
@endif

@if(isset($application->data['personalization_text']))
- **Eklenecek Yazı:** {{ $application->data['personalization_text'] }}
@endif

@if(isset($application->data['corporate_size']))
- **Proje Büyüklüğü:** {{ $application->data['corporate_size'] }}
@endif

@if(isset($application->data['notes']) && $application->data['notes'])
- **Ek Notlar:** {{ $application->data['notes'] }}
@endif

@if(isset($application->data['photo_path']))
> **Fotoğraf:** Müşteri bir fotoğraf yükledi. Yönetim panelinden görüntüleyebilirsiniz.
@endif

<x-mail::button :url="route('admin.dashboard')">
Yönetim Paneline Git
</x-mail::button>

İyi çalışmalar,<br>
{{ config('app.name') }} Otomasyon Sistemi
</x-mail::message>
