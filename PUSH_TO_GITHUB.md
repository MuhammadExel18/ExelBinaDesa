# Cara Push ke GitHub - Panduan Lengkap

## Masalah: Error 403 Permission Denied

Error ini terjadi karena credential GitHub yang tersimpan tidak sesuai dengan akun Anda.

## Solusi 1: Menggunakan Personal Access Token (RECOMMENDED)

### Langkah 1: Buat Personal Access Token

1. Buka: https://github.com/settings/tokens
2. Klik **"Generate new token"** → **"Generate new token (classic)"**
3. Isi form:
   - **Note**: ExelBinaDesa Project
   - **Expiration**: Pilih durasi (90 days atau No expiration)
   - **Select scopes**: Centang **`repo`** (akan otomatis centang semua di bawahnya)
4. Klik **"Generate token"**
5. **COPY TOKEN** yang muncul (hanya muncul sekali, simpan baik-baik!)

### Langkah 2: Push dengan Token

**Opsi A: Push dengan input manual**
```bash
git push -u origin main
```
- Username: `MuhammadExel18`
- Password: `<paste-token-anda-di-sini>`

**Opsi B: Masukkan token di URL (lebih mudah)**
```bash
git remote set-url origin https://<TOKEN_ANDA>@github.com/MuhammadExel18/ExelBinaDesa.git
git push -u origin main
```

Ganti `<TOKEN_ANDA>` dengan token yang sudah Anda buat.

## Solusi 2: Menggunakan GitHub CLI (gh)

1. Install GitHub CLI: https://cli.github.com/
2. Login:
```bash
gh auth login
```
3. Push:
```bash
git push -u origin main
```

## Solusi 3: Menggunakan SSH (Lebih Aman untuk Jangka Panjang)

### Langkah 1: Generate SSH Key
```bash
ssh-keygen -t ed25519 -C "your_email@example.com"
```
Tekan Enter untuk semua pertanyaan (default location dan no passphrase jika ingin).

### Langkah 2: Copy Public Key
```bash
cat ~/.ssh/id_ed25519.pub
```
Atau di Windows:
```bash
type C:\Users\<username>\.ssh\id_ed25519.pub
```

### Langkah 3: Tambahkan ke GitHub
1. Buka: https://github.com/settings/keys
2. Klik **"New SSH key"**
3. Paste public key yang sudah di-copy
4. Klik **"Add SSH key"**

### Langkah 4: Ubah Remote URL ke SSH
```bash
git remote set-url origin git@github.com:MuhammadExel18/ExelBinaDesa.git
git push -u origin main
```

## Verifikasi

Setelah berhasil push, cek di:
https://github.com/MuhammadExel18/ExelBinaDesa

## Troubleshooting

### Jika masih error 403:
1. Pastikan token memiliki permission `repo`
2. Pastikan username benar: `MuhammadExel18`
3. Hapus credential lama lagi jika perlu:
   ```bash
   cmdkey /delete:LegacyGeneric:target=git:https://github.com
   ```

### Jika token expired:
Buat token baru dan update remote URL lagi.

---

**RECOMMENDED**: Gunakan Solusi 1 (Personal Access Token) karena paling mudah dan cepat!

