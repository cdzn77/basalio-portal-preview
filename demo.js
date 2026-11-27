const start = document.querySelector('#start');
const status = document.querySelector('#status');
const workspace = document.querySelector('#workspace');
const frame = document.querySelector('#playground');
const controls = ['portal', 'branding', 'reset'].map(id => document.getElementById(id));
let client;
async function readFile(path, binary = false) {
  const response = await fetch(new URL(path, location.href));
  if (!response.ok) throw new Error('The demo package could not be downloaded.');
  return binary ? new Uint8Array(await response.arrayBuffer()) : response.text();
}
start.addEventListener('click', async () => {
  start.disabled = true;
  workspace.hidden = false;
  status.textContent = 'Loading WordPress and the Basalio preview. Please keep this tab open.';
  const reminder = setTimeout(() => { status.textContent = 'Still preparing your browser demo. The first WordPress download can take a minute or two.'; }, 30000);
  try {
    const [{startPlaygroundWeb}, plugin, theme, seed, safety] = await Promise.all([
      import('https://playground.wordpress.net/client/index.js'),
      readFile('./downloads/basalio-portal-free-0.1.0-rc.3.zip', true),
      readFile('./downloads/basalio-portal-0.1.0-rc.3.zip', true),
      readFile('./seed-demo.php'), readFile('./demo-safety.php')
    ]);
    client = await startPlaygroundWeb({
      iframe: frame,
      remoteUrl: 'https://playground.wordpress.net/remote.html',
      blueprint: {
        landingPage: '/', preferredVersions: {php:'8.3',wp:'7.1'}, features:{networking:false},
        steps: [
          {step:'defineWpConfigConsts',consts:{BPF_PUBLIC_PLAYGROUND_DEMO:true,DISABLE_WP_CRON:true}},
          {step:'writeFile',path:'/wordpress/wp-content/mu-plugins/basalio-demo.php',data:safety},
          {step:'installPlugin',pluginData:{resource:'literal',name:'basalio-portal-free.zip',contents:plugin},options:{activate:true}},
          {step:'installTheme',themeData:{resource:'literal',name:'basalio-portal.zip',contents:theme},options:{activate:true}},
          {step:'runPHP',code:seed},
          {step:'login',username:'admin'}
        ]
      }
    });
    await client.isReady();
    clearTimeout(reminder);
    status.textContent = 'Your demo is ready. Explore the portal or try the branding controls below.';
    controls.forEach(button => { button.disabled = false; });
    start.hidden = true;
    controls[0].focus();
  } catch(error) {
    clearTimeout(reminder);
    status.textContent = 'The browser demo could not start. Try again, or download the preview for a WordPress staging site.';
    console.error('Basalio demo startup failed:', error);
    start.disabled = false;
    start.textContent = 'Try starting again';
  }
});
document.querySelector('#portal').addEventListener('click',()=>client?.goTo('/'));
document.querySelector('#branding').addEventListener('click',()=>client?.goTo('/wp-admin/admin.php?page=basalio-portal-branding'));
document.querySelector('#reset').addEventListener('click',()=>{
  if (confirm('Discard the fictional changes in this demo and start again?')) location.reload();
});
