# IkuToys servis mimarisi

## Bileşenler ve veri sahipliği

```mermaid
flowchart LR
  Browser[API kullanan mağaza] --> Gateway[Nginx Gateway]
  Gateway --> Auth[User/Auth Service]
  Gateway --> Product[Product Service]
  Gateway --> Order[Order Service]
  Auth --> UserDB[(user_db)]
  Product --> ProductDB[(product_db)]
  Order --> OrderDB[(order_db)]
  Order -->|HTTP fiyat doğrulama| Product
  Product -->|JWT kontrolü| Auth
  Order -->|JWT kontrolü| Auth
  Product <--> Rabbit[RabbitMQ topic exchange]
  Order <--> Rabbit
  Rabbit --> Consumer[Notification consumer]
  Consumer --> Function[AWS Lambda Python 3.12 / local RIE]
  Function --> SMTP[Mailpit SMTP]
  Order --> Iyzico[iyzico Checkout Form]
  Logs[Docker JSON logs] --> Collector[Grafana Alloy]
  Collector --> Loki[Loki]
  Loki --> Grafana[Grafana]
```

## Kullanım senaryoları

```mermaid
flowchart TD
  Customer[Müşteri] --> Register[Kayıt/Giriş]
  Customer --> Browse[Katalog inceleme]
  Customer --> Cart[Sepet yönetimi]
  Customer --> Checkout[Sipariş oluşturma]
  Customer --> Payment[Ödeme]
  Customer --> Track[Sipariş takibi]
  Admin[Yönetici] --> Catalog[Kategori ve ürün yönetimi]
  Admin --> Roles[Kullanıcı rolü yönetimi]
  Admin --> Fulfillment[Kargolama/Teslim durumu]
```

## Saga durumları

```mermaid
stateDiagram-v2
  [*] --> pending: checkout + outbox
  pending --> awaiting_payment: stock.reserved
  pending --> rejected: stock.rejected
  awaiting_payment --> confirming: verified payment success
  awaiting_payment --> compensating: verified failure / unattempted expiry / cancellation
  confirming --> completed: stock.confirmed
  compensating --> compensated: stock.released
  completed --> shipped: admin
  shipped --> delivered: admin
  rejected --> [*]
  compensated --> [*]
  delivered --> [*]
```

## Başarılı sipariş

```mermaid
sequenceDiagram
  actor C as Customer
  participant O as Order
  participant R as RabbitMQ
  participant P as Product
  participant I as iyzico
  participant N as Notification
  C->>O: checkout + idempotency key
  O->>P: get authoritative prices in one private batch (HTTP)
  O->>O: transaction: order + items + outbox
  O-->>R: order.created (publisher confirm)
  R->>P: order.created
  P->>P: transaction: lock stock + reserve + outbox + deduplicate
  P-->>R: stock.reserved
  R->>O: stock.reserved
  C->>O: initialize payment
  O->>I: Checkout Form initialize
  I-->>C: hosted payment page
  I->>O: callback token
  O->>I: retrieve payment result
  I-->>O: verified result
  O-->>R: payment.completed
  R->>P: confirm reservation
  P-->>R: stock.confirmed
  R->>O: stock.confirmed
  O-->>R: order.completed
  R->>N: invoke email function
```

## Kompanzasyon

```mermaid
sequenceDiagram
  participant O as Order
  participant I as iyzico
  participant R as RabbitMQ
  participant P as Product
  I->>O: callback token
  O->>I: retrieve result
  I-->>O: verified FAILURE
  O->>O: state = compensating
  O-->>R: payment.failed
  R->>P: payment.failed
  P->>P: transaction: restore reserved stock once
  P-->>R: stock.released
  R->>O: stock.released
  O->>O: state = compensated
```

HTTP kimlik ve katalog sorguları kullanıcıya anlık yanıt verir. Stok ve sipariş durumları asenkron olaylarla tutarlı hale gelir. `docs/event.schema.json` olay zarfını tanımlar. İletim en az bir kezdir; tüketiciler olay ID'si ile tekrarları eler. Belirsiz ödeme sonucu otomatik kompanzasyon nedeni değildir; mutabakat gerekir.

Veritabanı işlemlerinin adım adım açıklaması ve resmî kaynak karşılaştırması: [microservices-decision.md](microservices-decision.md). Fiyatlar /api/internal/v1/prices üzerinden service key ile en fazla 100 ürünlük tek istekte alınır; bu rota gateway’de dışarı açılmaz.
