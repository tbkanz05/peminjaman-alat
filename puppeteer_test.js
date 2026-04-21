const puppeteer = require('puppeteer');

(async () => {
  const browser = await puppeteer.launch({ headless: "new" });
  const page = await browser.newPage();
  
  // Handle dialog: ALWAYS ACCEPT it
  page.on('dialog', async dialog => {
    console.log('Dialog message:', dialog.message());
    await dialog.accept();
  });

  try {
    await page.goto('http://127.0.0.1:8000/login');
    await page.type('input[name="email"]', 'petugas@gmail.com');
    await page.type('input[name="password"]', 'password');
    await page.click('button[type="submit"]');
    await page.waitForNavigation();

    await page.goto('http://127.0.0.1:8000/petugas/peminjaman');
    await page.waitForSelector('text="Tolak"');
    
    console.log("Found 'Tolak' button. Clicking...");
    await Promise.all([
      page.waitForNavigation(),
      page.click('.bg-red-600.text-white:has-text("Tolak")')
    ]);
    
    console.log("Clicked Tolak and navigation completed.");
    
    // Check if the success message or 'belum bayar' is visible
    const body = await page.content();
    if (body.includes('Pembayaran denda ditolak')) {
        console.log("SUCCESS message found in HTML.");
    } else {
        console.log("No success message found.");
    }
    if (body.includes('Belum Bayar')) {
        console.log("Belum Bayar is found in HTML.");
    } else {
        console.log("Belum Bayar is NOT found.");
    }

  } catch (error) {
    console.error("Error:", error);
  } finally {
    await browser.close();
  }
})();
