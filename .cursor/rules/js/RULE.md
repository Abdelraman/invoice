---
alwaysApply: false
description: Enforce JavaScript organization and handler conventions.
  Applies only when creating or modifying JavaScript files.
filePatterns:
  - "**/*.js"
---
# Cursor Rules for JavaScript Development

## JavaScript File Organization

When creating or modifying JavaScript functionality, ALWAYS follow these rules:

### 1. Use Specific JavaScript Files
- **NEVER** add JavaScript code directly in Blade templates using `<script>` tags or `@push('scripts')`
- **ALWAYS** use the appropriate dedicated JavaScript file in:
  `public/admin_assets/custom/js/`
- Each feature/module MUST have its own JavaScript file  
  (e.g. `invoices.js`, `students.js`, `packages.js`)

---

### 2. Function Naming Convention
- **ALWAYS** use the pattern:  
  `handle` + `FunctionName` (camelCase)

Examples:
- `handleInvoiceStatus()`
- `handleChangePackage()`
- `handleStudentSelection()`
- `handleInvoiceItemCalculation()`

---

### 3. Mandatory File Structure

Every JavaScript file MUST follow this structure:

```javascript
$(function () {

    handleFunctionName1();
    handleFunctionName2();
    handleFunctionName3();

});//end of document ready

let handleFunctionName1 = () => {
    // Implementation here
}

let handleFunctionName2 = () => {
    // Implementation here
}

let handleFunctionName3 = () => {
    // Implementation here
}
