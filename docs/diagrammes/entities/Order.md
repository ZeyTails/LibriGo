# Order

```plantuml
@startuml
hide empty members
skinparam classAttributeIconSize 0

class Order {
  +id: bigint
  +user_id: bigint
  +reference: string
  +status: enum
  +payment_method: string
  +phone_prefix: string
  +phone_number: string
  +coupon_id: bigint
  +coupon_code: string
  +subtotal: decimal
  +coupon_discount: decimal
  +fee: decimal
  +grand_total: decimal
  +fee_rate: decimal
  +currency: string
  +placed_at: datetime
}

@enduml
```
