# PowerShell script to run npm run dev with proper execution policy
Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope Process -Force
npm run dev

