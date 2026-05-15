from selenium import webdriver
from selenium.webdriver.chrome.service import Service
from selenium.webdriver.common.by import By
import time
import json

# Konfigurasi WebDriver (Pastikan chromedriver terpasang)
# driver = webdriver.Chrome()

def test_api_read():
    print("Memulai pengujian Selenium untuk endpoint READ...")
    driver = webdriver.Chrome()
    try:
        # Buka URL read.php
        driver.get("http://localhost/api_mahasiswa/read.php")
        time.sleep(2) # Tunggu loading
        
        # Ambil konten dari body (JSON response)
        content = driver.find_element(By.TAG_NAME, "pre").text
        data = json.loads(content)
        
        print("Response JSON berhasil dibaca via Selenium:")
        print(json.dumps(data, indent=4))
        
        if "data" in data:
            print("PENGUJIAN BERHASIL: Data mahasiswa ditemukan.")
        else:
            print("PENGUJIAN GAGAL: Format data tidak sesuai.")
            
    except Exception as e:
        print(f"Terjadi kesalahan: {e}")
    finally:
        driver.quit()

if __name__ == "__main__":
    print("Catatan: Pastikan server Apache & MySQL aktif dan URL dapat diakses.")
    # test_api_read() # Hapus komentar untuk menjalankan
