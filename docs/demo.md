# Kısa sunum akışı

1. Tek Compose komutunu gösterin; ps çıktısında üç ayrı DB ve healthy servisleri açın. init işleri exited(0) normaldir.
2. http://localhost:8088/ üzerinde müşteri oluşturun. Yönetim bölümünün görünmediğini gösterin.
3. Ürün seçip sepete koyun, teslimat girip sipariş oluşturun. pending → awaiting_payment akışını Akış detayları düğmesinden gösterin.
4. Gerçek ödeme başlatmadan Siparişi iptal et düğmesine basın. compensating → compensated sonrasında ürün stok sayısını kontrol edin.
5. Yönetici ile giriş yapıp ürün/kategori yönetimini ve kargolama yetkisini gösterin. Müşterinin aynı API’ye 403 almasını Postman/entegrasyon kanıtıyla karşılaştırın.
6. python scripts/integration-test.py çıktısındaki başarı, failure, broker kesintisi, son stok yarışı ve DLQ sonuçlarını açın. Ödeme sonucunun yerel test aracıyla simüle edildiğini açıkça söyleyin.
7. Mailpit’te tamamlanmış smoke sipariş onayını, Lambda logundaki gerçek invocation kaydını gösterin. Bu yerel AWS runtime emülasyonudur; AWS hesabında dağıtım yapılmadı.
8. Grafana Explore’da {service="gateway"} |= "smoke-..." sorgusuyla aynı correlation ID’yi takip edin.
9. compliance.md tablosundaki Not verified ve Partially satisfied maddelerini belirtin: ödev PDF kontrolü, gerçek iyzico, AWS FaaS dağıtımı, uzak CI.

Basit açıklama: Kullanıcı servisi “bu kişi kim ve yetkisi ne?” sorusunu yanıtlar. Ürün servisi “ürün ve boş stok kaç?” bilgisini tutar. Sipariş servisi müşterinin sepetini ve sipariş durumunu tutar. Gateway mağazanın tek kapısıdır. Sipariş servisi bir order.created mesajını kendi DB işleminde outbox’a kaydeder; broker dönmese de kayıt kalır. Ürün servisi mesajı alıp kendi DB’sinde stok ayırır. Ödeme başarısız olduğunda payment.failed mesajı stoğu geri bırakır. Her servis yalnız kendi verisine yazar; bütün servisleri kapsayan tek SQL transaction yerine bu yerel işlemler ve telafi mesajları kullanılır.
