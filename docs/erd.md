# ERD SoalKita

Diagram di bawah ditulis dengan Mermaid dan tampil otomatis di GitHub.

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email UK
        string password
        string role "admin | guru | user"
    }
    subjects {
        bigint id PK
        string name
    }
    questions {
        bigint id PK
        bigint subject_id FK
        bigint user_id FK "guru pembuat"
        text body
        enum difficulty "mudah | sedang | sulit"
        text explanation
    }
    question_options {
        bigint id PK
        bigint question_id FK
        string label "A-D"
        text body
        boolean is_correct
    }
    classrooms {
        bigint id PK
        string name
        string academic_year
        text description
    }
    classroom_user {
        bigint id PK
        bigint classroom_id FK
        bigint user_id FK "siswa"
    }
    exams {
        bigint id PK
        bigint user_id FK "guru pembuat"
        string title
        text description
        int duration_minutes
        datetime starts_at
        datetime ends_at
        boolean is_published
    }
    exam_question {
        bigint id PK
        bigint exam_id FK
        bigint question_id FK
    }
    exam_classroom {
        bigint id PK
        bigint exam_id FK
        bigint classroom_id FK
    }
    exam_attempts {
        bigint id PK
        bigint exam_id FK
        bigint user_id FK "siswa"
        datetime started_at
        datetime deadline_at
        datetime finished_at
        decimal score
        int correct_count
        int total_questions
    }
    attempt_answers {
        bigint id PK
        bigint exam_attempt_id FK
        bigint question_id FK
        bigint question_option_id FK
    }

    subjects ||--o{ questions : "memiliki"
    users ||--o{ questions : "membuat (guru)"
    questions ||--|{ question_options : "memiliki 4 pilihan"
    users ||--o{ classroom_user : "siswa"
    classrooms ||--o{ classroom_user : "beranggotakan"
    users ||--o{ exams : "membuat (guru)"
    exams ||--o{ exam_question : "berisi"
    questions ||--o{ exam_question : "dipakai di"
    exams ||--o{ exam_classroom : "diikuti"
    classrooms ||--o{ exam_classroom : "mengikuti"
    exams ||--o{ exam_attempts : "dikerjakan"
    users ||--o{ exam_attempts : "mengerjakan (siswa)"
    exam_attempts ||--o{ attempt_answers : "memiliki"
    questions ||--o{ attempt_answers : "dijawab"
    question_options ||--o{ attempt_answers : "dipilih"
```

## Catatan relasi

- `users.role` menentukan hak akses: **admin** (kelola mata pelajaran dan kelas), **guru** (bank soal, ujian, hasil), **user** (siswa: mengerjakan ujian).
- `classroom_user`, `exam_question`, dan `exam_classroom` adalah tabel pivot many-to-many.
- `exam_attempts` memiliki unique `(exam_id, user_id)`: satu siswa hanya boleh satu kali mengerjakan satu ujian.
- `attempt_answers` menyimpan satu jawaban per soal per percobaan (autosave memakai `updateOrCreate`).
