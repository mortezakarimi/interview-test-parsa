# High Priority

1. SQL Injection: The problem is the user input used in the raw query
2. Access Control: User ID pass by query string and not check the user can access it
3. Authentication: Code does not check the user is logged in and can access the resource
4. Invalid pagination: Pagination handled without any check and maybe invalid input passed and also should be handled by SQL not php code
5. N + 1 Query: Running a new query in each loop, that can handled with database join

# Medium Priority

6. Missing Error handling: Code don't have any error handling logic
7. Hard code configuration: Database path is hard coded in the code
8. Too much information fetch from database: "Select *" load all table information from database so private columns data
   maybe fetched
9. Input Validation: UserId, Page, Per values not validated before use
10. Insane per page value: Default per page records is too big
11. PHP code join: Join data for each orders handled in the PHP and in-memory style that slower that SQL query
12. Separation of concerns: Do every thing in the controller method is big problem, use services, models and other parts to handle each section of a task
13. Direct Access to global values: Reading direct values from "$_" global values is bad practice that prevent the code to be testable

# Low Priority

14. Missing content type header: Content type should defined to prevent unexpected content type decoding
15. Tight Coupling: Code coupled with PDO and sqlite so change database or use ORM is hard
16. Variable as reference: pass by reference in the loop can lead to problems when you have same name variables in the next steps of code
17. Hard Coded string: data soring in the SQL query is hard coded so you can't change data order easily
18. Cache disabled: Force client side cache to be disable decrease application performance
19. PDO Connection: in each request that send to the list method a new PDO connection created

