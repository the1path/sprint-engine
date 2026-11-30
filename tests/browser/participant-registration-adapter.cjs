/* Current installed, unmodified Pro adapter; older no-classifier checks remain separate. */
'use strict';
const fs=require('node:fs'),path=require('node:path');
const {request,jar,payload,post,control,f,ok,checks,reset}=require('./participant-registration.cjs');
(async()=>{
    try {
        for(const order of ['core-first','pro-first']) {
            control({action:'pro',order});control({action:'pro-classifier',enabled:false});reset();
            const before=control({action:'inspect',email:f.member.email});
            const cookies=jar(),form=await request(f.open.url,cookies);
            ok(form.status===200&&form.html.includes('name="password"'),order+' current adapter advertises known-open native signup');
            const data=payload(form.html),created=await post(f.open.url,cookies,data);
            ok(created.status===303&&created.headers.location===f.open.url&&control({action:'inspect',email:data.email}).user?.roles.join()==='subscriber',order+' adapter preserves native Subscriber and exact canonical return');
            ok(JSON.stringify(before.rows)===JSON.stringify(control({action:'inspect'}).rows),order+' registration creates no attempt or progress');
            control({action:'pro-policy'});const denied=await request(f.second.url,jar());
            ok(denied.status===403&&!denied.html.includes('name="password"')&&!denied.html.includes('PRIVATE BODY'),order+' adapter retains restricted denial without signup/private content');
            const login=f.open.url.split('/sprint/')[0]+'/wp-login.php',memberCookies=jar();await request(login,memberCookies);
            await post(login,memberCookies,{log:f.member.email,pwd:f.member.password,'wp-submit':'Log In',redirect_to:f.open.url,testcookie:'1'});
            const member=await request(f.open.url,memberCookies),after=control({action:'inspect',email:f.member.email});
            ok(member.status===200&&member.html.includes('Ready to start')&&before.user.id===after.user.id&&JSON.stringify(before.user.roles)===JSON.stringify(after.user.roles),order+' existing member sign-in retains native identity/role');
        }
    } finally {control({action:'pro',order:'off'});reset();}
    fs.writeFileSync(path.join(process.env.SE_TEST_EVIDENCE_DIR,'adapter-browser-'+process.env.SE_TEST_LANE+'.json'),JSON.stringify({checks:checks.length,passed:checks},null,2));
})().catch(e=>{console.error(e.stack);process.exitCode=1;});
