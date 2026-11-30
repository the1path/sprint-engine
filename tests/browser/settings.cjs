/* SE-032: native HTTP settings/navigation with JS and no JS. Guarded HTTPS fixtures. */
'use strict';
const fs = require('node:fs'), path = require('node:path'), cp = require('node:child_process');
const {chromium} = require('playwright');
const {request, jar, payload, post, control, f, ok, checks, reset} = require('./participant-registration.cjs');
const root = process.env.SE_TEST_EVIDENCE_DIR, lane = process.env.SE_TEST_LANE;
const base = f.open.url.split('/sprint/')[0], settings = base + '/wp-admin/edit.php?post_type=sprint_engine_sprint&page=sprint-engine-settings';
const option = 'sprint_engine_participant_accounts';
function fixture(action = 'inspect') {
    return JSON.parse(cp.execFileSync(process.env.SE_TEST_PHP || 'php', [...(process.env.SE_TEST_PHP_INI ? ['-c', process.env.SE_TEST_PHP_INI] : []), 'tests/browser/settings-fixture.php'], {input: JSON.stringify({action}), encoding: 'utf8', env: process.env}));
}
const selected = page => new URL(page.url()).searchParams.get('tab');
const cookieJar = async context => new Map((await context.cookies()).map(cookie=>[cookie.name,cookie.value]));
async function main() {
    control({action:'pro',order:'off'}); control({action:'pro-classifier',enabled:false}); reset();fixture('tutorial-reset');
    const browser = await chromium.launch({channel:'chrome',headless:true,args:['--host-resolver-rules=MAP signup.se0313.test 127.0.0.1','--no-proxy-server']});
    const shots = path.join(root,'settings-'+lane); fs.mkdirSync(shots,{recursive:true});
    try {
        const admin = await browser.newContext({ignoreHTTPSErrors:true,viewport:{width:1440,height:1100}});
        // Native WordPress fixture sessions, also used by the existing branding suites.
        await admin.addCookies(fixture('admin-session'));
        const state = await admin.storageState();
        for (const js of [true,false]) {
            const context = await browser.newContext({ignoreHTTPSErrors:true,javaScriptEnabled:js,storageState:state,viewport:{width:1440,height:1100}}), page = await context.newPage();
            const errors = []; page.on('pageerror', e => errors.push(e.message));
            const label = js ? 'JS' : 'no-JS';
            const before = fixture();
            await page.goto(settings);
            ok(await page.locator('.nav-tab[aria-current=page]').innerText() === 'General' && await page.getByRole('link',{name:'View Dashboard',exact:true}).isVisible(),label+' base URL opens General with Dashboard');
            for (const tab of ['general','participant-accounts','branding']) {
                await page.goto(settings+'&tab='+tab);
                ok(await page.locator('.nav-tab').count()===3 && await page.locator('.nav-tab[aria-current=page]').count()===1,label+' '+tab+' has native current-page navigation');
                ok(await page.locator('#se-branding-form').count()===Number(tab==='branding') && await page.locator('#sprint-engine-participants-form').count()===Number(tab==='participant-accounts') && await page.locator('#sprint-engine-tutorial-title').count()===Number(tab==='general'),label+' '+tab+' omits inactive forms');
                ok(await page.locator('script[src*="runner-settings.js"]').count()===Number(tab==='branding') && await page.locator('link[href*="runner-settings.css"]').count()===Number(tab==='branding') && await page.locator('script[src*="media-views"]').count()===Number(tab==='branding') && await page.locator('script[src*="participant-settings.js"]').count()===Number(tab==='participant-accounts'),label+' '+tab+' isolates media/preview/participant assets');
            }
            ok(JSON.stringify(before)===JSON.stringify(fixture()),label+' navigation preserves settings, confirmation generation, content, progress and versions');
            for (const query of ['&tab=invalid','&tab[]=branding','&tab=%3Cscript%3Ebad%3C%2Fscript%3E','&tab=https%3A%2F%2Foutside.invalid']) {
                await page.goto(settings+query);
                ok(await page.locator('.nav-tab[aria-current=page]').innerText()==='General' && !await page.locator('#se-branding-form').count(),label+' tampered navigation safely falls back: '+query);
            }
            await page.goto(settings+'#sprint-engine-participants');
            if(js) {await page.waitForURL(/tab=participant-accounts/);ok(await page.locator('#sprint-engine-participants-form').isVisible(),'Legacy fragment bookmark resolves client-side');}
            else {ok(await page.locator('.nav-tab[aria-current=page]').innerText()==='General','Legacy no-JS bookmark retains safe General');await page.getByRole('link',{name:'Participant Accounts',exact:true}).click();ok(selected(page)==='participant-accounts','No-JS bookmark has a usable direct Participant Accounts link');}

            control({action:'config',mode:'built_in',confirm:false}); await page.goto(settings+'&tab=participant-accounts');
            const group = page.getByRole('group',{name:'Confirm public account creation',exact:true});
            ok(!await group.locator('[type=checkbox]').isChecked() && await group.evaluate(el=>el.classList.contains('notice-warning')),label+' unchecked confirmation stays amber');if(js)await page.locator('#sprint-engine-participants').screenshot({path:path.join(shots,'participant-unconfirmed.png')});
            await group.locator('[type=checkbox]').check();
            const brandBefore = fixture().options.sprint_engine_runner_branding;
            await page.getByRole('button',{name:'Save participant settings',exact:true}).click(); await page.waitForLoadState('load');
            ok(selected(page)==='participant-accounts' && await group.evaluate(el=>el.classList.contains('notice-info')) && control({action:'inspect'}).operational,label+' explicit confirmation returns to Participant Accounts with current operational status');if(js)await page.locator('#sprint-engine-participants').screenshot({path:path.join(shots,'participant-operational.png')});
            ok(await page.locator('.notice-success').count()===1 && JSON.stringify(brandBefore)===JSON.stringify(fixture().options.sprint_engine_runner_branding),label+' participant save has one success notice and preserves branding');
            const staleJar = jar(), form = await request(f.open.url,staleJar), generation = control({action:'inspect'}).config.confirmation;
            for(const tab of ['branding','general','participant-accounts'])await page.goto(settings+'&tab='+tab);
            const submitted = payload(form.html), result = await post(f.open.url,staleJar,submitted);
            ok(result.status===303 && generation===control({action:'inspect'}).config.confirmation,label+' navigation does not stale an already-open registration form or rotate confirmation');

            const external = base+'/external-accounts/?provider=kept';
            async function choose(mode) {await page.goto(settings+'&tab=participant-accounts');await page.locator(`[name="${option}[mode]"][value="${mode}"]`).check();const panel=page.locator(`[data-participant-mode="${mode}"]`);if(!await panel.evaluate(el=>el.open))await panel.locator('summary').click();}
            await choose('external'); await page.locator('#sprint-engine-registration_url').fill(external); await page.locator('#sprint-engine-login_url').fill(external);
            await page.getByRole('button',{name:'Save participant settings',exact:true}).click(); await page.waitForLoadState('load');
            const valid = control({action:'inspect'}).config;
            await page.locator('#sprint-engine-registration_url').fill('https://outside.invalid/register');await page.getByRole('button',{name:'Save participant settings',exact:true}).click();await page.waitForLoadState('load');
            ok(selected(page)==='participant-accounts' && await page.locator('.notice-error').count()===1 && !await page.locator('.notice-success').count() && JSON.stringify(valid)===JSON.stringify(control({action:'inspect'}).config),label+' invalid participant save retains config and correct tab without false success');
            await choose('invitation');await page.getByRole('button',{name:'Save participant settings',exact:true}).click();await page.waitForLoadState('load');await choose('external');
            ok(await page.locator('#sprint-engine-registration_url').inputValue()===external && await page.locator('#sprint-engine-login_url').inputValue()===external,label+' mode switching retains both provider destinations');
            const participantsBefore = JSON.stringify(control({action:'inspect'}).config);
            await page.goto(settings+'&tab=branding');if(js)await page.locator('#se-primary').locator('xpath=ancestor::div[contains(@class,"wp-picker-container")]').locator('.wp-color-result').click();await page.locator('#se-primary').fill('#482070');await page.locator('#se-branding-font').selectOption('lato');await page.locator('#se-corner-style').selectOption('rounded');await page.getByRole('button',{name:'Save branding settings',exact:true}).click();await page.waitForLoadState('load');
            ok(selected(page)==='branding' && await page.locator('#se-primary').inputValue()==='#482070' && JSON.stringify(control({action:'inspect'}).config)===participantsBefore,label+' branding save returns to Branding and preserves participants');
            await page.locator('#se-primary').evaluate(el=>{el.value='#bad';});await page.getByRole('button',{name:'Save branding settings',exact:true}).click();await page.waitForLoadState('load');
            ok(selected(page)==='branding' && await page.locator('.notice-error').count()===1 && !await page.locator('.notice-success').count() && await page.locator('#se-primary').inputValue()==='#482070',label+' branding validation retains prior colour and active tab');
            await page.getByRole('button',{name:'Reset to defaults',exact:true}).focus();await Promise.all([page.waitForNavigation({waitUntil:'load'}),page.getByRole('button',{name:'Reset to defaults',exact:true}).press('Enter')]);
            ok(selected(page)==='branding' && await page.locator('#se-primary').inputValue()==='#205b48' && JSON.stringify(control({action:'inspect'}).config)===participantsBefore,label+' reset returns to Branding without changing participants');
            if(js) {
                for(const tab of ['general','participant-accounts','branding']) {
                    await page.goto(settings+'&tab='+tab);await page.screenshot({path:path.join(shots,tab+'-desktop.png'),fullPage:true});
                    for(const [width,rtl,zoom] of [[390,false,1],[320,true,1],[640,true,2]]) {
                        await page.setViewportSize({width,height:1100});await page.evaluate(({rtl,zoom})=>{document.documentElement.dir=rtl?'rtl':'ltr';document.documentElement.style.zoom=zoom;document.querySelectorAll('.nav-tab').forEach(el=>el.textContent=(el.dataset.originalLabel ||= el.textContent)+' — translated settings label');},{rtl,zoom});
                        await page.screenshot({path:path.join(shots,tab+'-'+width+'-'+zoom+'.png'),fullPage:true});
                        ok(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),tab+' reflows at '+width+'px RTL='+rtl+' zoom='+zoom);
                    }
                    await page.setViewportSize({width:1440,height:1100});
                }
                await page.goto(settings);const branding=page.getByRole('link',{name:'Branding',exact:true});await branding.focus();ok(await branding.evaluate(el=>el===document.activeElement && (getComputedStyle(el).outlineStyle!=='none'||getComputedStyle(el).boxShadow!=='none')),'Native tabs expose visible keyboard focus');await Promise.all([page.waitForURL(/tab=branding/),page.keyboard.press('Enter')]);ok(selected(page)==='branding','Enter follows native tab link');
            }
            ok(errors.length===0,label+' settings has no browser script errors');await context.close();
        }
        const page = await admin.newPage();
        reset();control({action:'policy',key:'users_can_register',value:0});await page.goto(settings+'&tab=participant-accounts');
        ok(await page.getByRole('group',{name:'Confirm public account creation',exact:true}).evaluate(el=>el.classList.contains('notice-warning')) && !control({action:'inspect'}).operational,'Invalid objective policy stays amber and never claims enabled registration');
        control({action:'policy',key:'users_can_register',value:1});control({action:'config',mode:'built_in',confirm:false});
        fixture('tutorial-reset');await page.goto(settings+'&tab=general');
        await page.getByRole('button',{name:'I know how to use Sprint Engine',exact:true}).click();await page.waitForLoadState('load');ok(selected(page)==='general' && fixture().options.sprint_engine_onboarding==='skipped','Tutorial Skip returns to General without installing');
        const snapshot=JSON.stringify(fixture().options);await page.goto(settings+'&tab=participant-accounts');await page.goto(settings+'&tab=general');ok(snapshot===JSON.stringify(fixture().options),'Tutorial navigation does not install or change decision');
        await page.getByRole('button',{name:'Install Tutorial Sprint',exact:true}).click();await page.waitForLoadState('load');const id=fixture().tutorial;ok(selected(page)==='general' && id>0 && await page.getByRole('link',{name:'Open Tutorial Sprint',exact:true}).isVisible() && await page.getByRole('link',{name:'Edit Tutorial Sprint',exact:true}).isVisible(),'Tutorial install returns to General with open/edit actions');
        fixture('tutorial-trash');await page.reload();await page.getByRole('button',{name:'Restore Tutorial Sprint',exact:true}).click();await page.waitForLoadState('load');ok(selected(page)==='general' && fixture().tutorial===id && fixture().tutorial_status==='publish','Explicit Tutorial restore retains identity and General');
        fixture('tutorial-draft');await page.reload();ok(!await page.getByRole('link',{name:'Open Tutorial Sprint',exact:true}).count() && await page.getByRole('link',{name:'Edit Tutorial Sprint',exact:true}).isVisible(),'Unready tutorial keeps editor action without claiming it is ready');
        control({action:'config',mode:'built_in',confirm:false});
        for(const url of [base+'/wp-admin/index.php',base+'/wp-admin/post.php?post='+f.open.id+'&action=edit']) {await page.goto(url);if(url.includes('post.php')){await page.locator('#editor .components-notice__action').filter({hasText:'Review participant setup'}).waitFor();const guide=page.getByRole('dialog').filter({hasText:/Welcome to (the editor|the block editor)/});if(await guide.count())await guide.getByRole('button',{name:/^Close( dialog)?$/}).click();await page.screenshot({path:path.join(shots,'editor-notice.png'),fullPage:true});}const href=await page.getByRole('link',{name:'Review participant setup',exact:true}).first().getAttribute('href');ok(new URL(href).searchParams.get('tab')==='participant-accounts','Setup notice deep-links directly from '+new URL(url).pathname);}
        await page.goto(settings+'&tab=participant-accounts');const nonce=await page.locator('#sprint-engine-participants-form [name=_wpnonce]').inputValue();const before=JSON.stringify(fixture().options);
        const values={option_page:'sprint_engine_participants',action:'update',_wpnonce:nonce,[option+'[mode]']:'invitation'};
        let response=await post(base+'/wp-admin/options.php',await cookieJar(admin),{...values,_wpnonce:'invalid'});ok(response.status===403 && before===JSON.stringify(fixture().options),'Invalid participant nonce retains all settings');
        response=await request(base+'/wp-admin/options.php?'+new URLSearchParams(values),await cookieJar(admin));ok(response.status===403 && before===JSON.stringify(fixture().options),'GET cannot save participant settings');
        response=await request(settings+'&tab=branding',jar());ok(response.status===302,'Anonymous Settings request uses native login');
        const member=await browser.newContext({ignoreHTTPSErrors:true}),mp=await member.newPage();await mp.goto(base+'/wp-login.php');await mp.locator('#user_login').fill(f.member.email);await mp.locator('#user_pass').fill(f.member.password);await mp.locator('#wp-submit').click();await mp.waitForLoadState('load');response=await request(settings+'&tab=branding',await cookieJar(member));ok(response.status===403,'Subscriber cannot view Settings tab');response=await post(base+'/wp-admin/options.php',await cookieJar(member),values);ok(response.status===403 && before===JSON.stringify(fixture().options),'Admin form nonce does not grant Subscriber settings capability');await member.close();
        await admin.close();
    } finally {await browser.close();reset();}
    fs.writeFileSync(path.join(root,'settings-browser-'+lane+'.json'),JSON.stringify({checks:checks.length,passed:checks,browser:browser.version(),node:process.version,playwright:require('playwright/package.json').version},null,2));
}
main().catch(e=>{console.error(e.stack);process.exitCode=1;});
