# ReadingProgress

```plantuml
@startuml
hide empty members
skinparam classAttributeIconSize 0

class ReadingProgress {
  +id: bigint
  +user_id: bigint
  +book_id: bigint
  +current_page: int
  +page_count: int
  +percentage: float
  +status: string
  +total_time_ms: int
  +session_time_ms: int
  +last_read_at: datetime
  +started_at: datetime
  +completed_at: datetime
  +metadata: json
}

@enduml
```
