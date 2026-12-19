# Week 09 — Error Handling and Debugging

Nguyen Long Vu · 23070310 · INS3064

| Assignment | Source | Demo |
| --- | --- | --- |
| Exercise 09 | [Safe Form Processing, Custom Exceptions & Error Logger](exercise/) | *(Add YouTube URL after recording OBS demo)* |
| Homework 09 | [Robust Calculator (Exceptions, Logging & Session History)](homework/) | *(Add YouTube URL after recording OBS demo)* |

## Three takeaways

1. `try-catch-finally` blocks separate normal application logic from error recovery and guarantee cleanup or logging runs every time.
2. Custom exception classes (`ValidationException`, `DatabaseException`, `DivisionByZeroException`, etc.) let controllers handle different error categories with distinct user messages and log levels.
3. Never expose raw PHP stack traces to end users — show friendly messages in the UI while writing timestamped technical details to an append-only log file protected from web access.
