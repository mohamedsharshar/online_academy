const puppeteer = require('puppeteer');

(async () => {
  try {
    const browser = await puppeteer.launch({ headless: 'new' });
    const page = await browser.newPage();
    await page.goto('http://127.0.0.1:8000/login', { waitUntil: 'networkidle2' });
    
    const beforeHtmlClass = await page.evaluate(() => document.documentElement.className);
    console.log('HTML class BEFORE click:', beforeHtmlClass);
    
    await page.click('button[aria-label="Toggle Theme"]');
    await new Promise(r => setTimeout(r, 1000)); // wait 1 sec
    
    const afterHtmlClass = await page.evaluate(() => document.documentElement.className);
    console.log('HTML class AFTER click:', afterHtmlClass);
    
    const bodyBg = await page.evaluate(() => window.getComputedStyle(document.body).backgroundColor);
    console.log('Body background AFTER click:', bodyBg);
    
    await browser.close();
  } catch(e) {
    console.error(e);
    process.exit(1);
  }
})();
