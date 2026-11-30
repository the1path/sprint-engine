'use strict';
const fs=require('node:fs'),path=require('node:path'),{chromium}=require('playwright');
const {f,control,checks,ok,reset}=require('./participant-registration.cjs');
(async()=>{
 reset();const baseline=JSON.stringify(control({action:'inspect'}).rows);
 const browser=await chromium.launch({channel:'chrome',headless:true,args:['--host-resolver-rules=MAP signup.se0313.test 127.0.0.1','--no-proxy-server']});
 try{
  const context=await browser.newContext({ignoreHTTPSErrors:true}),page=await context.newPage();await page.goto(f.open.url);
  ok(await page.locator('.se-runner__registration').isVisible(),'Fresh packaged installation offers native registration on an eligible Sprint');
  const email='installer-browser-'+Date.now()+'-'+require('node:crypto').randomBytes(5).toString('hex')+'@example.invalid';
  await page.locator('[name=first_name]').fill('Synthetic');await page.locator('[name=last_name]').fill('Installer');await page.locator('[name=email]').fill(email);await page.locator('[name=password]').fill('Synthetic-installer-password-36!');
  await page.getByRole('button',{name:'Create account',exact:true}).click();await page.getByText('Ready to start',{exact:true}).waitFor();
  const user=control({action:'inspect',email}).user;ok(user?.roles.join()==='subscriber'&&user.login.startsWith('synthetic.installer'),'Native account/authentication establishes expected Subscriber and readable login');
  ok(page.url()===f.open.url&&JSON.stringify(control({action:'inspect'}).rows)===baseline,'Canonical Ready creates no attempt or Step progress');
  await page.getByRole('button',{name:'Start Sprint',exact:true}).click();await page.getByText('PRIVATE BODY CANARY',{exact:true}).waitFor();
  const after=control({action:'inspect'}).rows.sprint_engine_enrolments.filter(r=>Number(r.user_id)===user.id);ok(after.length===1&&after[0].status==='in_progress'&&Number(after[0].current_step_id)===f.open.step,'Explicit Runner Start persists exactly one canonical attempt and resume Step');
  await page.reload();await page.getByText('PRIVATE BODY CANARY',{exact:true}).waitFor();const resumed=control({action:'inspect'}).rows.sprint_engine_enrolments.filter(r=>Number(r.user_id)===user.id);
  ok(resumed.length===1&&resumed[0].id===after[0].id&&resumed[0].current_step_id===after[0].current_step_id,'Fresh Runner reload resumes the same attempt and Step');
 }finally{await browser.close();}
 fs.writeFileSync(path.join(process.env.SE_TEST_EVIDENCE_DIR,'installer-browser-'+process.env.SE_TEST_LANE+'.json'),JSON.stringify({checks:checks.length,passed:checks},null,2));
})().catch(e=>{console.error(e.stack);process.exitCode=1});
