<x-mail::message>
# Merhaba {{ $application->name }},

Randevu talebinizi başarıyla aldık! Tasarım ekibimiz belirttiğiniz tarihte detayları konuşmak üzere sizinle iletişime geçecektir.

**Randevu Detayları:**
- **Tarih:** {{ \Carbon\Carbon::parse($application->data['appointment_date'])->format('d.m.Y') }}
- **Saat:** {{ $application->data['appointment_time'] }}

<x-mail::panel>
**Hizmet Türü:** {{ $application->data['service_type'] == 'repair' ? 'Oyuncak Hastanesi (Onarım)' : ($application->data['service_type'] == 'new_sewing' ? 'Sıfırdan Özel Dikim' : ($application->data['service_type'] == 'personalization' ? 'Kişiselleştirme' : 'Kurumsal & Toptan')) }}
</x-mail::panel>

Bizi tercih ettiğiniz için teşekkür ederiz.

Sevgilerle,<br>
**{{ config('app.name') }} Ekibi**
</x-mail::message>
