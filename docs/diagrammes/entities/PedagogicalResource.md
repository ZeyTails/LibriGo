# PedagogicalResource

```plantuml
@startuml
hide empty members
skinparam classAttributeIconSize 0

class PedagogicalResource {
  +id: bigint
  +title: string
  +slug: string
  +type: string
  +description: text
  +language: string
  +page_count: int
  +uploaded_by_user_id: bigint
  +category_id: bigint
  +department_code: string
  +specialization_code: string
  +course_name: string
  +academic_year: string
  +semester: string
  +level: string
  +file_format: string
  +file_path: string
  +mime_type: string
  +file_size_bytes: int
  +visibility: string
  +status: string
  +is_downloadable: bool
  +is_readable_online: bool
  +published_at: datetime
}

class User
class Category
class PedagogicalResourceAttachment
class PedagogicalListItem

PedagogicalResource "0..*" --> "1" User : uploader
PedagogicalResource "0..*" --> "1" Category : category
PedagogicalResource "1" --> "0..*" PedagogicalResourceAttachment : attachments
PedagogicalResource "1" <-- "0..*" PedagogicalListItem : listItems
PedagogicalResource "0..*" -- "0..*" User : inUsersLists
@enduml
```
