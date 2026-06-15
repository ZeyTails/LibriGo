# PedagogicalResourceAttachment

```plantuml
@startuml
hide empty members
skinparam classAttributeIconSize 0

class PedagogicalResourceAttachment {
  +id: bigint
  +pedagogical_resource_id: bigint
  +file_path: string
  +original_filename: string
  +file_format: string
  +mime_type: string
  +file_size_bytes: int
  +display_order: int
}

class PedagogicalResource

PedagogicalResourceAttachment "0..*" --> "1" PedagogicalResource : resource
@enduml
```
