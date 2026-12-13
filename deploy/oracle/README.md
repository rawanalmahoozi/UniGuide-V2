# Deploying UniGuide on Oracle Cloud (Always Free)

Everything runs on one free server: the Laravel website, the Python AI service
(quiz + chatbot) and Ollama. The SQLite database and uploaded videos are kept on
the server's disk, so nothing disappears.

Time needed: about 1 hour, mostly waiting for installs.

---

## Part 1: Push the project to GitHub (on your laptop)

The server downloads the code from GitHub, so your latest version must be there.

In VS Code: **Source Control** → write a message (e.g. `UniGuide v3 + Oracle deploy`) → **Commit** → **Sync / Push**.

Note your repo URL and branch, e.g. `https://github.com/rawanUOB/UniGuide.git` and `rawan`.

> If the repo is **private**, the server will ask for a username and password when cloning.
> Use your GitHub username and a **personal access token** (GitHub → Settings → Developer settings →
> Personal access tokens → Fine-grained → read-only access to this repo) as the password.

---

## Part 2: Create the server (Oracle website)

1. Sign up at **cloud.oracle.com** (a card is needed for identity verification; Always Free resources are not charged).
2. Menu → **Compute → Instances → Create instance**.
3. **Name:** `uniguide`
4. **Image:** click *Change image* → **Canonical Ubuntu 24.04**.
5. **Shape:** click *Change shape* → **Ampere** → `VM.Standard.A1.Flex` → **2 OCPUs, 12 GB memory**.
   (Check it says *Always Free-eligible*.)
6. **Networking:** keep the defaults, and make sure **Assign a public IPv4 address** is on.
7. **SSH keys:** choose **Generate a key pair for me** → **Download private key**. Keep this file safe; it is your login.
8. Click **Create**. Wait until the status is **Running**, then copy the **Public IP address**.

> **"Out of capacity" error?** The free Arm servers are popular. Try again later, or pick
> another Availability Domain on the create page.

### Open the web ports in Oracle's network firewall
1. On the instance page, click the **Subnet** link → **Security Lists** → the default security list.
2. **Add Ingress Rules** twice:
   - Source CIDR `0.0.0.0/0`, IP Protocol TCP, Destination port **80**
   - Source CIDR `0.0.0.0/0`, IP Protocol TCP, Destination port **443**

---

## Part 3: Connect to the server (from your laptop)

Open PowerShell in the folder where the key was downloaded:

```powershell
ssh -i .\ssh-key-XXXX.key ubuntu@YOUR_PUBLIC_IP
```

Type `yes` the first time. You are now on the server (the prompt shows `ubuntu@uniguide`).

> If Windows complains the key's permissions are "too open", right-click the key file →
> Properties → Security → Advanced → Disable inheritance → remove every user except yourself.

---

## Part 4: Install UniGuide (on the server)

Download the setup script from your repo and run it (change the URL and branch to yours):

```bash
git clone --branch rawan https://github.com/rawanUOB/UniGuide.git /tmp/uniguide-setup
bash /tmp/uniguide-setup/deploy/oracle/setup.sh https://github.com/rawanUOB/UniGuide.git rawan
```

It takes 15–30 minutes (downloading the AI model is the slowest part). When it finishes it prints:

```
UniGuide is running at:  http://YOUR_PUBLIC_IP
```

Then create your admin login:

```bash
cd /var/www/uniguide
php artisan uniguide:make-admin your@email.com
```

Open `http://YOUR_PUBLIC_IP` in your browser. Done.

---

## Updating the site later

1. Change things on your laptop → commit → push to GitHub.
2. SSH into the server and run:

```bash
bash /var/www/uniguide/deploy/oracle/update.sh
```

---

## Useful commands (on the server)

| What | Command |
|---|---|
| Is the AI service running? | `sudo systemctl status uniguide-ai` |
| AI service errors | `sudo journalctl -u uniguide-ai -n 50` |
| Restart the AI service | `sudo systemctl restart uniguide-ai` |
| Laravel errors | `tail -n 50 /var/www/uniguide/storage/logs/laravel.log` |
| Is Ollama working? | `ollama run llama3.2 "hello"` |
| Back up the database | `cp /var/www/uniguide/database/database.sqlite ~/backup-$(date +%F).sqlite` |

---

## Good to know

- **Database:** the server starts with the data from your seeders (14 universities, all majors,
  scholarships). Edits you made on your laptop's local database are not copied.
- **Chatbot speed:** the AI runs on the server's CPU, so answers take around 10–30 seconds.
  For faster (but simpler) answers, use the smaller model: run `ollama pull llama3.2:1b` and
  change `"model": "llama3.2"` to `"llama3.2:1b"` in `AI-Services/main.py`.
- **HTTPS (optional):** the site works on `http://IP`. For a proper `https://` address you need a
  domain name. A free one from duckdns.org works: point it at your IP, set `server_name` in
  `/etc/nginx/sites-available/uniguide`, then run
  `sudo apt install certbot python3-certbot-nginx && sudo certbot --nginx`.
- **Keep it free:** don't create more than 2 OCPUs / 12 GB of Arm instances in total.
