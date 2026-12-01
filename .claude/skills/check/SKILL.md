---
name: check
description: Check a change in the running app like a user would. A fresh checker agent does it in a browser and reports back.
argument-hint: <what to check>
context: fork
agent: checker
disable-model-invocation: true
---

Check this in the running app, the way a user would: $ARGUMENTS
