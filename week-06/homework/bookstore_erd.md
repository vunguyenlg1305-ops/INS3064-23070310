# Online Bookstore Database — Entity-Relationship Diagram (ERD)

**Course:** INS3064 — Multimedia Design and Web Development  
**Assignment:** Week 06 — Homework 06 (Database Design)  
**Student:** Nguyen Long Vu (`23070310`)  
**Database Name:** `bookstore_db` (3NF, InnoDB, `utf8mb4`)

---

## 1. Visual Text-Based ERD (Crow's Foot Notation)

Legend:
- `||--o{` : One-to-Many (`1:N`, mandatory parent, optional children)
- `|o--o{` : Optional One-to-Many (`0..1:N`, nullable FK)
- `}o--o{` : Many-to-Many (`M:N`, resolved via junction table)
- `PK` = Primary Key, `FK` = Foreign Key, `UK` = Unique Key

```text
                       +----------------------+
                       |      publishers      |
                       +----------------------+
                       | PK publisher_id      |
                       |    name (UK)         |
                       |    address           |
                       |    website           |
                       |    email             |
                       |    created_at        |
                       +----------+-----------+
                                  | 1
                                  | publishes
                                  | 0..N
+------------------+   +----------v-----------+   +--------------------+
|     authors      |   |        books         |   |     categories     |
+------------------+   +----------------------+   +--------------------+
| PK author_id     |   | PK book_id           |   | PK category_id     |
|    full_name     |   |    title             |   |    name (UK)       |
|    biography     |   |    isbn (UK)         |   |    description     |
|    nationality   |   |    price (> 0)       |   | FK parent_id ------+--+
|    birth_year    |   |    stock_quantity    |   |    created_at      |  |
|    created_at    |   |    publication_date  |   +---------+----------+  |
+--------+---------+   |    pages             |             | ^  (0..1:N  |
         | 1           |    description       |           1 | |  self-ref)|
         |             | FK publisher_id      |             | +-----------+
         | 0..N        |    created_at        |             | 0..N
+--------v---------+   +--+--------+-------+--+   +---------v----------+
|   book_authors   |      | 1      | 1     | 1    |  book_categories   |
+------------------+      |        |       |      +--------------------+
| PK,FK book_id    |<-----+        |       +----->| PK,FK book_id      |
| PK,FK author_id  |               |              | PK,FK category_id  |
|    author_order  |               |              +--------------------+
+------------------+               |
                                   |
          +------------------------+------------------------+
          | 0..N                                            | 0..N
+---------v----------+                            +---------v----------+
|    order_items     |                            |      reviews       |
+--------------------+                            +--------------------+
| PK order_item_id   |                            | PK review_id       |
| FK order_id        |                            | FK book_id         |
| FK book_id         |                            | FK customer_id     |
|    quantity (> 0)  |                            |    rating (1..5)   |
|    unit_price (>0) |                            |    comment         |
|    subtotal (>= 0) |                            |    review_date     |
+---------+----------+                            +---------+----------+
          | 1..N                                            | 0..N
          |                                                 |
          | 1                                               | 1
+---------v----------+                            +---------v----------+
|       orders       | 0..N                    1  |     customers      |
+--------------------+----------------------------+--------------------+
| PK order_id        |           places           | PK customer_id     |
| FK customer_id     |                            |    full_name       |
|    order_date      |                            |    email (UK)      |
|    status (ENUM)   |                            |    password_hash   |
|    total_amount    |                            |    phone           |
|    shipping_address|                            |    address         |
+--------------------+                            |    created_at      |
                                                  +--------------------+
```

---

## 2. Entities & Attributes Specification

### 1. `authors`
| Attribute | Data Type | Constraints | Description |
| --- | --- | --- | --- |
| `author_id` | `INT UNSIGNED` | `PK`, `AUTO_INCREMENT` | Surrogate primary key |
| `full_name` | `VARCHAR(120)` | `NOT NULL` | Author's full name |
| `biography` | `TEXT` | `NULL` | Short author biography |
| `nationality` | `VARCHAR(60)` | `NULL` | Author's country/nationality |
| `birth_year` | `SMALLINT UNSIGNED` | `NULL` | Year of birth |
| `created_at` | `DATETIME` | `NOT NULL`, `DEFAULT CURRENT_TIMESTAMP` | Record creation timestamp |

### 2. `publishers`
| Attribute | Data Type | Constraints | Description |
| --- | --- | --- | --- |
| `publisher_id` | `INT UNSIGNED` | `PK`, `AUTO_INCREMENT` | Surrogate primary key |
| `name` | `VARCHAR(150)` | `NOT NULL`, `UNIQUE` | Publisher name |
| `address` | `VARCHAR(255)` | `NULL` | Headquarters address |
| `website` | `VARCHAR(200)` | `NULL` | Official website URL |
| `email` | `VARCHAR(100)` | `NULL`, `UNIQUE` | Contact email |
| `created_at` | `DATETIME` | `NOT NULL`, `DEFAULT CURRENT_TIMESTAMP` | Record creation timestamp |

### 3. `categories`
| Attribute | Data Type | Constraints | Description |
| --- | --- | --- | --- |
| `category_id` | `INT UNSIGNED` | `PK`, `AUTO_INCREMENT` | Surrogate primary key |
| `name` | `VARCHAR(100)` | `NOT NULL`, `UNIQUE` | Category/genre name |
| `description` | `TEXT` | `NULL` | Category description |
| `parent_id` | `INT UNSIGNED` | `FK -> categories(category_id)`, `NULL` | Parent category for sub-genres (`NULL` for top-level) |
| `created_at` | `DATETIME` | `NOT NULL`, `DEFAULT CURRENT_TIMESTAMP` | Record creation timestamp |

### 4. `books`
| Attribute | Data Type | Constraints | Description |
| --- | --- | --- | --- |
| `book_id` | `INT UNSIGNED` | `PK`, `AUTO_INCREMENT` | Surrogate primary key |
| `publisher_id` | `INT UNSIGNED` | `FK -> publishers(publisher_id)`, `NOT NULL` | Book publisher |
| `title` | `VARCHAR(200)` | `NOT NULL` | Book title |
| `isbn` | `VARCHAR(20)` | `NOT NULL`, `UNIQUE` | Unique ISBN-13 identifier |
| `price` | `DECIMAL(10,2)` | `NOT NULL`, `CHECK (price > 0)` | Current catalog price |
| `stock_quantity` | `INT UNSIGNED` | `NOT NULL`, `DEFAULT 0`, `CHECK (stock_quantity >= 0)` | Units available in stock |
| `publication_date` | `DATE` | `NULL` | Official publication date |
| `pages` | `SMALLINT UNSIGNED` | `NULL`, `CHECK (pages > 0)` | Page count |
| `description` | `TEXT` | `NULL` | Book summary |
| `created_at` | `DATETIME` | `NOT NULL`, `DEFAULT CURRENT_TIMESTAMP` | Record creation timestamp |

### 5. `book_authors` *(Junction Table — Resolves M:N between `books` and `authors`)*
| Attribute | Data Type | Constraints | Description |
| --- | --- | --- | --- |
| `book_id` | `INT UNSIGNED` | `PK`, `FK -> books(book_id)` | Reference to book |
| `author_id` | `INT UNSIGNED` | `PK`, `FK -> authors(author_id)` | Reference to author |
| `author_order` | `TINYINT UNSIGNED` | `NOT NULL`, `DEFAULT 1`, `CHECK (author_order >= 1)` | Display order for co-authored books |

### 6. `book_categories` *(Junction Table — Resolves M:N between `books` and `categories`)*
| Attribute | Data Type | Constraints | Description |
| --- | --- | --- | --- |
| `book_id` | `INT UNSIGNED` | `PK`, `FK -> books(book_id)` | Reference to book |
| `category_id` | `INT UNSIGNED` | `PK`, `FK -> categories(category_id)` | Reference to category |

### 7. `customers`
| Attribute | Data Type | Constraints | Description |
| --- | --- | --- | --- |
| `customer_id` | `INT UNSIGNED` | `PK`, `AUTO_INCREMENT` | Surrogate primary key |
| `full_name` | `VARCHAR(120)` | `NOT NULL` | Customer's full name |
| `email` | `VARCHAR(120)` | `NOT NULL`, `UNIQUE` | Login & contact email |
| `password_hash` | `VARCHAR(255)` | `NOT NULL` | Hashed account password |
| `phone` | `VARCHAR(25)` | `NULL` | Contact phone number |
| `address` | `VARCHAR(255)` | `NULL` | Default shipping address |
| `created_at` | `DATETIME` | `NOT NULL`, `DEFAULT CURRENT_TIMESTAMP` | Account registration timestamp |

### 8. `orders`
| Attribute | Data Type | Constraints | Description |
| --- | --- | --- | --- |
| `order_id` | `INT UNSIGNED` | `PK`, `AUTO_INCREMENT` | Surrogate primary key |
| `customer_id` | `INT UNSIGNED` | `FK -> customers(customer_id)`, `NOT NULL` | Customer who placed the order |
| `order_date` | `DATETIME` | `NOT NULL`, `DEFAULT CURRENT_TIMESTAMP` | Order placement timestamp |
| `status` | `ENUM` | `NOT NULL`, `DEFAULT 'pending'` | `'pending'`, `'processing'`, `'shipped'`, `'delivered'`, `'cancelled'` |
| `total_amount` | `DECIMAL(10,2)` | `NOT NULL`, `DEFAULT 0.00`, `CHECK (total_amount >= 0)` | Total order value |
| `shipping_address` | `VARCHAR(255)` | `NOT NULL` | Delivery address snapshot for this order |

### 9. `order_items` *(Resolves M:N between `orders` and `books`)*
| Attribute | Data Type | Constraints | Description |
| --- | --- | --- | --- |
| `order_item_id` | `INT UNSIGNED` | `PK`, `AUTO_INCREMENT` | Surrogate primary key |
| `order_id` | `INT UNSIGNED` | `FK -> orders(order_id)`, `NOT NULL` | Parent order |
| `book_id` | `INT UNSIGNED` | `FK -> books(book_id)`, `NOT NULL` | Ordered book |
| `quantity` | `INT UNSIGNED` | `NOT NULL`, `CHECK (quantity > 0)` | Number of copies ordered |
| `unit_price` | `DECIMAL(10,2)` | `NOT NULL`, `CHECK (unit_price > 0)` | Price per unit at time of purchase |
| `subtotal` | `DECIMAL(10,2)` | `NOT NULL`, `CHECK (subtotal >= 0)` | Line item subtotal (`quantity * unit_price`) |

### 10. `reviews`
| Attribute | Data Type | Constraints | Description |
| --- | --- | --- | --- |
| `review_id` | `INT UNSIGNED` | `PK`, `AUTO_INCREMENT` | Surrogate primary key |
| `book_id` | `INT UNSIGNED` | `FK -> books(book_id)`, `NOT NULL` | Reviewed book |
| `customer_id` | `INT UNSIGNED` | `FK -> customers(customer_id)`, `NOT NULL` | Reviewer |
| `rating` | `TINYINT UNSIGNED` | `NOT NULL`, `CHECK (rating BETWEEN 1 AND 5)` | Star rating (1–5) |
| `comment` | `TEXT` | `NULL` | Written review comment |
| `review_date` | `DATETIME` | `NOT NULL`, `DEFAULT CURRENT_TIMESTAMP` | Review submission timestamp |

*(Unique constraint `uq_reviews_book_customer (book_id, customer_id)` ensures each customer writes at most one review per book.)*

---

## 3. Relationships Summary

| Relationship | Cardinality | Implementation | Referential Actions |
| --- | --- | --- | --- |
| `publishers` → `books` | `1:N` | `books.publisher_id` FK | `ON DELETE RESTRICT ON UPDATE CASCADE` |
| `categories` → `categories` | `0..1:N` | `categories.parent_id` self-FK | `ON DELETE SET NULL ON UPDATE CASCADE` |
| `books` ↔ `authors` | `M:N` | `book_authors (book_id, author_id)` | `ON DELETE CASCADE ON UPDATE CASCADE` |
| `books` ↔ `categories` | `M:N` | `book_categories (book_id, category_id)` | `ON DELETE CASCADE ON UPDATE CASCADE` |
| `customers` → `orders` | `1:N` | `orders.customer_id` FK | `ON DELETE RESTRICT ON UPDATE CASCADE` |
| `orders` → `order_items` | `1:N` | `order_items.order_id` FK | `ON DELETE CASCADE ON UPDATE CASCADE` |
| `books` → `order_items` | `1:N` | `order_items.book_id` FK | `ON DELETE RESTRICT ON UPDATE CASCADE` |
| `books` → `reviews` | `1:N` | `reviews.book_id` FK | `ON DELETE CASCADE ON UPDATE CASCADE` |
| `customers` → `reviews` | `1:N` | `reviews.customer_id` FK | `ON DELETE CASCADE ON UPDATE CASCADE` |

---

## 4. Third Normal Form (3NF) Justification

1. **First Normal Form (1NF):** Every column holds a single atomic value (no comma-separated author lists or category lists inside `books`, and no repeating `item1`, `item2` columns inside `orders`).
2. **Second Normal Form (2NF):** Every table with a composite primary key (`book_authors`, `book_categories`) has no non-key attributes depending on only part of the key (`author_order` depends on the exact `(book_id, author_id)` pair). All other tables use single-column surrogate PKs, so partial dependencies cannot occur.
3. **Third Normal Form (3NF):** No non-key attribute depends transitively on another non-key attribute. For example, publisher address and website depend on `publisher_id` (stored in `publishers`), not on `book_id`; customer name and email depend on `customer_id` (stored in `customers`), not on `order_id`. Note that `order_items.unit_price` and `orders.shipping_address` are intentional **historical snapshots** of transaction data at purchase time, not redundant references to current catalog/profile values.
