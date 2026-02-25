---
alwaysApply: false
description: Enforce strict formatting for all curl API request examples and debugging output.
  Always use multipart/form-data with multi-line curl commands and -F fields only.
---
# cURL Output Rule (Form Data, Multi-line)

When generating any API request example or debugging output:

- ALWAYS output a multi-line `curl` command
- NEVER print the curl on a single line
- ALWAYS use `multipart/form-data`
- ALWAYS use `-F` for all request fields
- NEVER use `-d`, `--data`, or JSON bodies
- NEVER create, save, or reference any external files
- NEVER include Authorization headers

Headers:
- ALWAYS include:
  -H "Accept: application/json"

Form rules:
- Text fields MUST be:
  -F "field=value"
- File fields MUST be:
  -F "file=@/absolute/or/relative/path"

Output rules:
- Each curl flag MUST be on its own line using `\`
- The output MUST be directly runnable in a terminal
- Output ONLY the curl command unless explanation is explicitly requested
