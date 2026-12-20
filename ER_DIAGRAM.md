# ER Diagram – CN5006

```mermaid
erDiagram
    ROLES ||--o{ USERS : "έχει"
    USERS ||--o{ RESERVATIONS : "δημιουργεί"
    BOOKS ||--o{ RESERVATIONS : "δεσμεύεται"
    USERS ||--o{ LOANS : "πραγματοποιεί"
    BOOKS ||--o{ LOANS : "δανείζεται"

    ROLES {
      tinyint id PK
      varchar name UK
    }
    USERS {
      int id PK
      varchar username UK
      varchar email UK
      varchar password_hash
      tinyint role_id FK
      timestamp created_at
    }
    BOOKS {
      int id PK
      varchar isbn
      varchar title
      varchar author
      varchar publisher
      smallint publication_year
      varchar category
    }
    RESERVATIONS {
      int id PK
      int user_id FK
      int book_id FK
      datetime reservation_date
      enum status
      datetime expires_at
    }
    LOANS {
      int id PK
      int user_id FK
      int book_id FK
      datetime loan_date
      date due_date
      datetime return_date
      enum status
    }
```

## Περιγραφή
- **roles:** Οι διαθέσιμοι ρόλοι (Μέλος, Βιβλιοθηκονόμος).
- **users:** Στοιχεία λογαριασμού. Το `password_hash` αποθηκεύει αποκλειστικά hash κωδικού.
- **books:** Φυσικά αντίτυπα. Κάθε εγγραφή είναι ένα αντίτυπο, ακόμη και αν υπάρχουν πολλά αντίτυπα του ίδιου τίτλου.
- **reservations:** Συσχετίζει ένα μέλος με συγκεκριμένο αντίτυπο και διατηρεί την κατάσταση της κράτησης.
- **loans:** Καταγράφει τον δανεισμό αντιτύπου, ημερομηνία λήξης και επιστροφής.

Οι σχέσεις είναι 1:N. Ένας ρόλος αντιστοιχεί σε πολλούς χρήστες, ένας χρήστης μπορεί να έχει πολλές κρατήσεις και πολλούς δανεισμούς, ενώ ένα αντίτυπο μπορεί να εμφανίζεται στο ιστορικό πολλών κρατήσεων/δανεισμών. Η επιχειρησιακή συνθήκη διαθεσιμότητας είναι ότι ένα αντίτυπο δεν μπορεί να δοθεί σε νέα κράτηση όταν έχει ενεργή κράτηση ή ενεργό/εκπρόθεσμο δανεισμό. Ο έλεγχος αυτός πρέπει να εκτελείται από το backend μέσα σε transaction με κλείδωμα της εγγραφής (`SELECT ... FOR UPDATE`) κατά την υλοποίηση των λειτουργιών του Β΄ Μέρους.
