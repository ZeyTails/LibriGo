# Coupon

```plantuml
@startuml
hide empty members
skinparam classAttributeIconSize 0

class Coupon {
  +id: bigint
  +code: string
  +name: string
  +description: text
  +discount_type: string
  +discount_value: decimal
  +max_discount_amount: decimal
  +min_subtotal: decimal
  +applies_to: string
  +usage_limit: int
  +usage_limit_per_user: int
  +is_active: bool
  +starts_at: datetime
  +ends_at: datetime
}

class CouponUsage
class Order

Coupon "1" --> "0..*" CouponUsage : usages
Coupon "1" --> "0..*" Order : orders
@enduml
```
