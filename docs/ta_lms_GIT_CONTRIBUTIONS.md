# Git contribution and deadline evidence
The evaluation sheet asks for a Git contribution snapshot. Do not fabricate commits or contribution graphs. Each group member should make their own meaningful commits in the shared repository and push them before the deadline.

Suggested workflow:
1. One member creates a private/public repository and adds all group members as collaborators.
2. Each member clones the repository and works on a separate branch, e.g. `feature/catalog`, `feature/auth`, `feature/loans`.
3. Commit actual work with clear messages: `Add book catalog search`, `Implement login validation`, `Add borrowing and return flow`.
4. Push branches and open pull requests; review and merge after testing.
5. Capture the repository Contributors/Insights graph and commit history for the evaluation sheet.

Useful commands:
```bash
git init
git add .
git commit -m "Initial Library Management System"
git branch -M main
git remote add origin YOUR_REPOSITORY_URL
git push -u origin main
```
The commands above only create an initial commit. Each contributor must commit their own work for individual contribution evidence.
