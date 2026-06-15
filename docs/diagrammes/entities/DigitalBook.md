# DigitalBook

```plantuml
@startuml
hide empty members
skinparam classAttributeIconSize 0

class DigitalBook {
  +id: bigint
  +book_id: bigint
  +modern_publisher: string
  +modern_publication_date: date
  +file_format: string
  +file_path: string
  +original_filename: string
  +file_size_mb: decimal
  +licence: enum
}

 
@enduml
```
