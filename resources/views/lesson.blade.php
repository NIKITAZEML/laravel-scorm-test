<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><script src="https://cdn.tailwindcss.com"></script><title>SCORM урок</title></head>
<body class="min-h-screen bg-slate-100 text-slate-900">
<header class="bg-slate-900 text-white"><div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4"><b>SCORM кабинет</b><form method="post" action="{{ route('logout') }}">@csrf<button class="text-sm text-slate-300">Выйти ({{ auth()->user()->name }})</button></form></div></header>
<main class="mx-auto max-w-6xl p-6">
@if(session('success'))<div class="mb-4 rounded-lg bg-emerald-50 p-3 text-emerald-700">{{ session('success') }}</div>@endif
@if(auth()->user()->name === 'admin')<form method="post" enctype="multipart/form-data" action="{{ route('scorm.upload') }}" class="mb-6 flex gap-3 rounded-xl bg-white p-4 shadow">@csrf<input type="file" name="file" accept=".zip" required class="flex-1"><button class="rounded-lg bg-indigo-600 px-4 py-2 text-white">Загрузить SCORM</button></form>@endif
@if($sco)<script>
window.scormState={};window.scormDirty=false;
window.scormApi={Initialize:()=>{window.scormDirty=true;return'true'},Terminate:()=>{window.scormSave&&window.scormSave();return'true'},GetValue:k=>window.scormState[k]||'',SetValue:(k,v)=>{window.scormState[k]=String(v);window.scormDirty=true;return'true'},Commit:()=>{window.scormSave&&window.scormSave();return'true'},GetLastError:()=> '0',GetErrorString:()=>'',GetDiagnostic:()=>''};
window.API_1484_11=window.scormApi;window.API={LMSInitialize:window.scormApi.Initialize,LMSFinish:window.scormApi.Terminate,LMSGetValue:window.scormApi.GetValue,LMSSetValue:window.scormApi.SetValue,LMSCommit:window.scormApi.Commit,LMSGetLastError:window.scormApi.GetLastError,LMSGetErrorString:window.scormApi.GetErrorString,LMSGetDiagnostic:window.scormApi.GetDiagnostic};
</script>@endif
@if($sco)<section class="overflow-hidden rounded-2xl bg-white shadow"><div class="border-b px-5 py-4"><h1 class="font-semibold">{{ $scorm->title }}</h1><p class="text-sm text-slate-500">{{ $sco->title }}</p></div><iframe class="h-[calc(100vh-190px)] min-h-[600px] w-full border-0" src="{{ route('scorm.content', [$scorm->uuid, trim($sco->entry_url, '/')]) }}"></iframe></section>
@else<div class="rounded-2xl bg-white p-10 text-center shadow"><h1 class="text-xl font-semibold">SCORM-курс пока не загружен</h1><p class="mt-2 text-slate-500">Администратор может загрузить ZIP-архив выше.</p></div>@endif
</main>
@if($sco)<script>
const launchUrl=@json(route('scorm.launch',$sco->uuid)), progressUrl=@json(route('scorm.progress',$sco->uuid)), csrf=@json(csrf_token()); let state=window.scormState,dirty=false;
async function launch(){const j=await (await fetch(launchUrl)).json();state=j.tracking.details||{};if(j.tracking.suspend_data)state['cmi.suspend_data']=j.tracking.suspend_data;if(j.tracking.lesson_location)state['cmi.core.lesson_location']=j.tracking.lesson_location;state['cmi.core.lesson_status']=j.tracking.lesson_status||state['cmi.core.lesson_status'];state['cmi.completion_status']=j.tracking.completion_status||state['cmi.completion_status']}
async function save(){if(!dirty&&!window.scormDirty)return;dirty=false;window.scormDirty=false;await fetch(progressUrl,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrf},body:JSON.stringify({data:state}),keepalive:true})} window.scormSave=save;
window.API={LMSInitialize:()=>{dirty=true;return'true'},LMSFinish:()=>{save();return'true'},LMSGetValue:k=>state[k]||'',LMSSetValue:(k,v)=>{state[k]=String(v);dirty=true;return'true'},LMSCommit:()=>{save();return'true'},LMSGetLastError:()=> '0',LMSGetErrorString:()=>'',LMSGetDiagnostic:()=>''};
window.API_1484_11={Initialize:window.API.LMSInitialize,Terminate:window.API.LMSFinish,GetValue:window.API.LMSGetValue,SetValue:window.API.LMSSetValue,Commit:window.API.LMSCommit,GetLastError:window.API.LMSGetLastError,GetErrorString:window.API.LMSGetErrorString,GetDiagnostic:window.API.LMSGetDiagnostic};
launch();window.addEventListener('beforeunload',()=>{state['cmi.core.exit']='suspend';save()});
</script>@endif</body></html>
