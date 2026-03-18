# CouponUsage

```plantuml
@startuml
hide empty members
skinparam classAttributeIconSize 0

class CouponUsage {
  +id: bigint
  +coupon_id: bigint
  +user_id: bigint
  +order_id: bigint
  +discount_amount: decimal
  +used_at: datetime
}

class Coupon
class User
class Order

CouponUsage "0..*" --> "1" Coupon : coupon
CouponUsage "0..*" --> "1" User : user
CouponUsage "0..*" --> "1" Order : order
@enduml
```
