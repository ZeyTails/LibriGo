# OrderItem

```plantuml
@startuml
hide empty members
skinparam classAttributeIconSize 0

class OrderItem {
  +id: bigint
  +order_id: bigint
  +book_id: bigint
  +type: string
  +days: int
  +unit_price: decimal
  +price_per_day: decimal
  +discount_rate: decimal
  +line_total: decimal
  +title: string
  +author: string
  +year: string
  +cover: string
}

@enduml
```
