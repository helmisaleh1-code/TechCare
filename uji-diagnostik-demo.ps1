# Local development only. This script sends invented demo data, not device data.
$token = Read-Host 'Tempel kode pemeriksaan sekali pakai dari admin'
$confirm = Read-Host 'Kirim data FIKTIF berikut ke database lokal? Ketik YA'
if ($confirm -ne 'YA') { Write-Host 'Dibatalkan.'; return }
$body = @{
    consent = $true
    report = @{
        device_model = 'DEMO - Laptop Uji'
        os = 'Windows 11 (simulasi)'
        processor = 'CPU demo'
        cpu_percent = 25
        ram_percent = 87
        ram_total_gib = 16
        storage_percent = 92
        storage_total_gib = 512
        battery_percent = 80
        battery_plugged = $false
        complaint = 'DATA UJI FIKTIF: laptop terasa lambat'
        ai_analysis = 'SIMULASI: RAM tinggi dan penyimpanan hampir penuh; belum diuji AI atau teknisi.'
        analysis_mode = 'manual'
    }
} | ConvertTo-Json -Depth 5
Invoke-RestMethod -Uri 'http://127.0.0.1:8000/api/diagnostics' -Method Post -Headers @{Authorization = "Bearer $token"} -ContentType 'application/json' -Body $body
Remove-Variable token -ErrorAction SilentlyContinue
