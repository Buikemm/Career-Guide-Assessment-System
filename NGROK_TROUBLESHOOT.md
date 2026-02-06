# Ngrok Troubleshooting Guide

## Quick Checks:

### 1. Is XAMPP Apache Running?
- Open XAMPP Control Panel
- Check if Apache shows "Running" (green)
- If not, click "Start" button
- Make sure no errors appear

### 2. Is Ngrok Running?
- Check your terminal/command prompt where you ran ngrok
- It should show: "Session Status: online"
- If it shows "offline" or disconnected, restart it

### 3. Test Localhost First
- Open browser and go to: `http://localhost`
- Should redirect to `http://localhost/career_guide/`
- If this doesn't work, ngrok won't work either

### 4. Restart Ngrok
1. Stop ngrok (Ctrl+C in the terminal)
2. Restart it: `ngrok http 80`
3. Copy the new forwarding URL
4. Try again

### 5. Check Port Conflicts
- If port 80 is busy, ngrok might fail
- Try: `ngrok http 8080` (if Apache is on port 8080)
- Or check XAMPP config to see what port Apache uses

### 6. Check Ngrok Status
- Open: http://localhost:4040
- This is ngrok's web interface
- Check if it shows any errors

## Common Issues:

**Issue**: "tunnel session expired"
- **Fix**: Restart ngrok (free accounts have time limits)

**Issue**: "bind: address already in use"
- **Fix**: Another process is using port 80. Stop other web servers or change Apache port

**Issue**: "connection refused"
- **Fix**: XAMPP Apache is not running. Start it first.

## Step-by-Step Fix:

1. **Start XAMPP Apache**
   ```
   - Open XAMPP Control Panel
   - Click "Start" on Apache
   - Wait for green "Running" status
   ```

2. **Test Localhost**
   ```
   - Visit: http://localhost
   - Should redirect to Career Guide
   ```

3. **Start Ngrok**
   ```bash
   ngrok http 80
   ```

4. **Get New URL**
   - Copy the forwarding URL from terminal
   - Format: https://xxxx-xx-xx-xx-xx.ngrok-free.app

5. **Test Ngrok URL**
   - Visit the ngrok URL
   - Should work now!
