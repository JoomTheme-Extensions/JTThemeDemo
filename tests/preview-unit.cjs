// Executes the original preview.js against a minimal DOM double. Not a browser/layout test.
const fs=require('fs'),vm=require('vm'),assert=require('assert');
class E {
 constructor(){this.hidden=false;this.dataset={};this.attrs={};this.events={};this.open=false;}
 addEventListener(k,f){this.events[k]=f} setAttribute(k,v){this.attrs[k]=v} getAttribute(k){return this.attrs[k]}
 querySelector(s){return this.one?.[s]||null} querySelectorAll(s){return this.all?.[s]||[]}
 getClientRects(){return this.hidden ? [] : [{}]}
 focus(){this.focused=true} contains(t){return t===this}
}
const stage=new E(),controls=new E(),mobileControls=new E(),menu=new E(),frame=new E(),wrap=new E(),switcher=new E(),shot=new E(),err=new E(),figure=new E(),summary=new E(),backdrop=new E(),close=new E();
frame.attrs.src='https://demo.example.test/';shot.closest=()=>figure;shot.complete=false;close.href='https://catalog.example.test/';menu.one={'summary':summary,'[data-jt-mobile-backdrop]':backdrop};
const shots=[new E(),new E()],lives=[new E(),new E()],buttons=[new E(),new E()];buttons.forEach(x=>x.dataset.jtDevice='mobile');
const preview=new E();preview.one={'[data-jt-stage]':stage,'[data-jt-devices]':controls,'[data-jt-mobile-devices]':mobileControls,'[data-jt-mobile-menu]':menu,'#jt-demo-frame':frame,'[data-jt-image-wrap]':wrap,'[data-jt-view-switch]':switcher,'[data-jt-preview-image]':shot,'[data-jt-image-error]':err,'[data-jt-close]':close};preview.all={'[data-jt-show-screenshot]':shots,'[data-jt-show-live]':lives,'[data-jt-device]':buttons};
const doc=new E();doc.one={'[data-jt-preview]':preview};let navigated=null;const ctx={document:doc,window:{addEventListener(){},location:{assign:x=>navigated=x}}};
vm.runInNewContext(fs.readFileSync('media/js/preview.js','utf8'),ctx);
const results=[];function test(name,f){try{f();results.push({name,pass:true})}catch(e){results.push({name,pass:false,error:e.message})}}
test('device changes and duplicate controls synchronize',()=>{menu.open=true;buttons[0].events.click();assert.equal(stage.dataset.device,'mobile');assert(buttons.every(x=>x.attrs['aria-pressed']==='true'));assert.equal(menu.open,false);assert(summary.focused)});
test('screenshot unloads iframe and hides device controls',()=>{shots[0].events.click();assert.equal(frame.attrs.src,'about:blank');assert(frame.hidden);assert(!wrap.hidden);assert(controls.hidden);assert(mobileControls.hidden);assert(lives[0].focused)});
test('live view restores original URL and controls',()=>{lives[0].events.click();assert.equal(frame.attrs.src,'https://demo.example.test/');assert(!frame.hidden);assert(wrap.hidden);assert(!controls.hidden)});
test('image failure hides figure and shows status',()=>{shot.events.error();assert(figure.hidden);assert(!err.hidden)});
test('Escape closes mobile menu before navigating',()=>{menu.open=true;doc.events.keydown({key:'Escape'});assert(!menu.open);assert.equal(navigated,null)});
test('Escape navigates to catalog',()=>{doc.events.keydown({key:'Escape'});assert.equal(navigated,close.href)});
console.log(JSON.stringify(results,null,2));if(results.some(x=>!x.pass))process.exit(1);

