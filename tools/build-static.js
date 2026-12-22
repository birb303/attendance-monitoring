// Rebuilds docs/ (the static GitHub Pages demo) from the running PHP app on 127.0.0.1:5530 loaded with demo-seed.sql.
// Usage: node tools/build-static.js <app folder> <app folder>/docs   (needs Playwright; edit the require path below)
const { chromium } = require('C:/Users/My PC/Documents/WEBSITE DEVELOPMENT/coffee-shop/node_modules/playwright');
const fs = require('fs'), path = require('path');
const SRC = process.argv[2], OUT = process.argv[3], BASE = 'http://127.0.0.1:5530/';
const UIDS = ['A1B2C3D4','B2C3D4E5','C3D4E5F6','D4E5F6A7','E5F6A7B8','F6A7B8C9'];
const NOTICE = `<div class="demo-notice" role="note">Static demo by <a href="https://birb303.github.io/jgarcia/" target="_blank" rel="noopener noreferrer">Jairo Garcia</a> with made-up data. The PHP back end is not running, so nothing is saved. <a href="https://github.com/birb303/attendance-monitoring" target="_blank" rel="noopener noreferrer">View the code</a></div>`;
const NOTICE_CSS = `<style>.demo-notice{position:fixed;right:16px;bottom:16px;z-index:9999;max-width:340px;padding:10px 14px;border-radius:8px;background:rgba(42,42,42,.92);color:#fff;font:13px/1.4 sans-serif;box-shadow:0 4px 14px rgba(0,0,0,.2)}.demo-notice a{color:#fff;text-decoration:underline}</style>`;

function rewrite(h) {
  h = h.replace(/studentEdit\.php\?UID=([A-Za-z0-9]+)/g, 'studentEdit-$1.html');
  h = h.replace(/action="studentEditTb\.php[^"]*"/g, 'action="studentData.html"');
  const map = {
    'export-pdf.php': 'attendance.pdf', 'export-excel.php': 'attendance.xls',
    'insertDB.php': 'studentData.html', 'studentDelete.php': 'studentData.html',
    'process-signup.php': 'signup-success.html', 'logout.php': 'index.html', 'login.php': 'index.html',
    'adminhome.php': 'adminhome.html', 'userhome.php': 'userhome.html',
    'studentData.php': 'studentData.html', 'registration.php': 'registration.html',
    'UIDContainer.php': 'UIDContainer.html',
  };
  for (const [a, b] of Object.entries(map)) h = h.split(a).join(b);
  h = h.replace(/method="post"/gi, 'method="get"');
  return h;
}
function finish(h, extraScript = '') {
  h = rewrite(h);
  h = h.replace('</head>', NOTICE_CSS + '</head>');
  h = h.replace(/<\/body>(?![\s\S]*<\/body>)/, NOTICE + extraScript + '</body>');
  return h;
}
const write = (f, d) => { fs.mkdirSync(path.dirname(path.join(OUT, f)), { recursive: true }); fs.writeFileSync(path.join(OUT, f), d); console.log('wrote', f); };

(async () => {
  fs.rmSync(OUT, { recursive: true, force: true }); fs.mkdirSync(OUT, { recursive: true });
  const b = await chromium.launch();
  const login = async (u) => { const c = await b.newContext(); const r = c.request;
    await r.post(BASE + 'login.php', { form: { username: u, password: 'demo1234' }, maxRedirects: 0 }); return r; };
  const admin = await login('demo-admin'), user = await login('demo-user');
  const get = async (r, p) => { const res = await r.get(BASE + p); if (!res.ok()) throw new Error(p + ' ' + res.status()); return res; };

  const loginJs = `<script>document.querySelector('.login-form').addEventListener('submit',function(e){e.preventDefault();var u=document.getElementById('username').value.toLowerCase();location.href=u.indexOf('user')>-1?'userhome.html':'adminhome.html';});</script>`;
  const loginHint = `<p style="max-width:300px;text-align:center;font:14px sans-serif;margin-top:8px">Demo: enter <b>demo-admin</b> or <b>demo-user</b> with any password.</p>`;
  let lp = await (await get(admin, 'login.php')).text();
  lp = lp.replace('</form>', '</form>' + loginHint);
  write('index.html', finish(lp, loginJs));

  for (const [p, o] of [['adminhome.php','adminhome.html'],['studentData.php','studentData.html'],['registration.php','registration.html']])
    write(o, finish(await (await get(admin, p)).text()));
  write('userhome.html', finish(await (await get(user, 'userhome.php')).text()));
  for (const u of UIDS) write(`studentEdit-${u}.html`, finish(await (await get(admin, 'studentEdit.php?UID=' + u)).text()));
  for (const f of ['signup.html','signup-success.html']) write(f, finish(fs.readFileSync(path.join(SRC, f), 'utf8')));

  write('fetch-attendance.json', await (await get(admin, 'fetch-attendance.php')).text());
  write('validate-email.json', '{"available":true}');
  write('UIDContainer.html', 'A1B2C3D4');
  const pdf = await admin.post(BASE + 'export-pdf.php', { form: { submit: '' } }); write('attendance.pdf', await pdf.body());
  write('attendance.xls', await (await get(admin, 'export-excel.php')).body());

  for (const d of ['css','img']) fs.cpSync(path.join(SRC, d), path.join(OUT, d), { recursive: true, filter: s => !s.endsWith('.zip') });
  fs.mkdirSync(path.join(OUT, 'js'));
  for (const f of fs.readdirSync(path.join(SRC, 'js'))) {
    let j = fs.readFileSync(path.join(SRC, 'js', f), 'utf8');
    j = j.replace('fetch("fetch-attendance.php")', 'fetch("fetch-attendance.json")')
         .replace('"validate-email.php?email="', '"validate-email.json?email="');
    if (f === 'clearAttendance.js') j = 'function clearAttendanceTable() {\n  alert("Static demo: clearing records needs the PHP back end, so it is turned off here.");\n}\n';
    write('js/' + f, j);
  }
  write('.nojekyll', '');
  await b.close();
})().catch(e => { console.error(e); process.exit(1); });
