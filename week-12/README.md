# Week 12 — Product Management (MVC, uploads, pagination)

| Assignment | Folder | Video |
|---|---|---|
| Exercise 12 (Product Manager CRUD, image upload, dashboard) | [exercise](exercise) | TODO |
| Homework 12 — Product Management System | [homework](homework) | [Homework 12 demo](https://youtu.be/cAN3bF3LlPI) |

## Key things I learned
- Foreign keys with `ON DELETE SET NULL` keep data consistent when a parent row is deleted.
- Safe file uploads: check the extension and the real MIME type, limit the size, rename the file.
- Pagination with `COUNT(*)` + `LIMIT` / `OFFSET`, keeping search and filter values in every link.
