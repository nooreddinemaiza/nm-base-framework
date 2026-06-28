<?php

$view->layout('layouts', 'main.php');
$view->section('styles');
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<?php
$view->endSection();
$view->section('content');
?>

<!-- HERO -->
<section class="relative min-h-screen flex flex-col items-center justify-center text-center px-6 py-24 overflow-hidden bg-white dark:bg-[#0D1117]">

  <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_60%_40%_at_50%_0%,rgba(88,166,255,0.08),transparent)] dark:bg-[radial-gradient(ellipse_60%_40%_at_50%_0%,rgba(88,166,255,0.12),transparent)]"></div>

  <!-- Badge -->
  <div class="inline-flex items-center gap-2 mb-8 px-4 py-1.5 rounded-full border border-blue-200 bg-blue-50 dark:border-blue-800/40 dark:bg-blue-950/30">
    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
    <span class="font-mono text-[0.68rem] uppercase tracking-widest text-blue-600 dark:text-blue-400 font-medium">v1.0.0 — First Release</span>
  </div>

  <!-- Title -->
  <h1 class="font-mono font-bold leading-[1.1] tracking-tight text-5xl sm:text-6xl lg:text-7xl text-slate-900 dark:text-slate-50 mb-6">
    <span class="logo" style=" max-width: 150px;display: block;margin: 5px auto;"><?= $logo_url ?></span> Base<br>
    <span class="text-emerald-500 dark:text-emerald-400">Framework</span>
  </h1>

  <!-- Subtitle -->
  <p class="max-w-xl text-base sm:text-lg font-light text-slate-500 dark:text-slate-400 mb-10">
    A lightweight PHP MVC framework built from scratch with OOP principles —
    routing, queues, scheduling, Redis, and a clean template engine, all under one roof.
  </p>

  <!-- CTA buttons -->
  <div class="flex flex-wrap gap-3 justify-center mb-12">
    <a href="#architecture"
       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md font-mono text-[0.82rem] font-medium bg-blue-500 text-white hover:bg-blue-400 transition-colors">
      <svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="currentColor"><path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0Zm1.5 4.5a1.5 1.5 0 1 0-3 0 1.5 1.5 0 0 0 3 0ZM8 7a1 1 0 0 0-1 1v4.5a1 1 0 0 0 2 0V8a1 1 0 0 0-1-1Z"/></svg>
      Explore Architecture
    </a>
    <a href="#structure"
       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md font-mono text-[0.82rem] font-medium border border-slate-200 text-slate-500 hover:border-slate-400 hover:text-slate-700 transition-colors dark:border-slate-700 dark:text-slate-400 dark:hover:border-slate-500 dark:hover:text-slate-200">
      <svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="currentColor"><path d="M2 2.5A2.5 2.5 0 0 1 4.5 0h8.75a.75.75 0 0 1 .75.75v12.5a.75.75 0 0 1-.75.75h-2.5a.75.75 0 0 1 0-1.5h1.75v-2h-8a1 1 0 0 0-.714 1.7.75.75 0 0 1-1.072 1.05A2.495 2.495 0 0 1 2 11.5Z"/></svg>
      View File Tree
    </a>
    <a href="https://github.com/nooreddinemaiza/nm-base-framework" target="_blank" rel="noopener"
       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md font-mono text-[0.82rem] font-medium border border-slate-200 text-slate-500 hover:border-slate-900 hover:text-slate-900 transition-colors dark:border-slate-700 dark:text-slate-400 dark:hover:border-slate-300 dark:hover:text-white">
      <svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="currentColor"><path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.013 8.013 0 0 0 16 8c0-4.42-3.58-8-8-8Z"/></svg>
      GitHub
    </a>
    <a href="https://nooreddinemaiza.github.io/projects/nm-base-framework.html" target="_blank" rel="noopener"
       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md font-mono text-[0.82rem] font-medium border border-emerald-200 text-emerald-600 hover:bg-emerald-50 transition-colors dark:border-emerald-800/50 dark:text-emerald-400 dark:hover:bg-emerald-950/30">
      <svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="currentColor"><path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8Zm8-6.5a6.5 6.5 0 1 0 0 13 6.5 6.5 0 0 0 0-13Z"/><path d="M6.5 7.75A.75.75 0 0 1 7.25 7h1a.75.75 0 0 1 .75.75v2.75h.25a.75.75 0 0 1 0 1.5h-2a.75.75 0 0 1 0-1.5h.25v-2h-.25a.75.75 0 0 1-.75-.75ZM8 6a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z"/></svg>
      Project Page
    </a>
  </div>

  <!-- Version chip -->
  <div class="inline-flex items-center gap-2 px-3 py-1 rounded font-mono text-[0.7rem] bg-slate-100 border border-slate-200 text-slate-500 dark:bg-slate-800/50 dark:border-slate-700 dark:text-slate-400">
    <svg class="w-3 h-3 text-emerald-400" viewBox="0 0 16 16" fill="currentColor"><path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8Zm8-6.5a6.5 6.5 0 1 0 0 13 6.5 6.5 0 0 0 0-13Z"/></svg>
    PHP 8.x · OOP · MVC · v1.0.0
  </div>
</section>

<hr class="border-slate-100 dark:border-slate-800">

<!-- ARCHITECTURE -->
<section class="max-w-5xl mx-auto px-6 py-20" id="architecture">

  <p class="font-mono text-[0.7rem] uppercase tracking-widest text-blue-500 dark:text-blue-400 mb-2">// architecture</p>
  <h2 class="font-mono font-bold text-2xl sm:text-3xl text-slate-900 dark:text-slate-50 mb-3">Core Modules</h2>
  <p class="text-sm text-slate-500 dark:text-slate-400 max-w-lg mb-10">
    Every layer is isolated into a focused module. Here's what lives under the hood.
  </p>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-px bg-slate-100 dark:bg-slate-800 border border-slate-100 dark:border-slate-800 rounded-xl overflow-hidden">
    <?php
    $modules = [
      ['icon'=>'🔀','title'=>'Routing','color'=>'blue',
       'desc'=>'Compiles named routes with dynamic segments into optimised regex patterns. Dispatches HTTP requests to the right controller action.',
       'tags'=>['Router.php','Route.php','RouteCompiler.php','Request.php','Response.php']],
      ['icon'=>'🗄','title'=>'Database & Query Builder','color'=>'emerald',
       'desc'=>'Fluent query builder with joins, aggregates, and where clauses. Wraps PDO with transaction management and SQL validation.',
       'tags'=>['QueryBuilder.php','JoinBuilder.php','WhereBuilder.php','SqlValidator.php']],
      ['icon'=>'⚙️','title'=>'Queue System','color'=>'violet',
       'desc'=>'Async job processing via Database, Redis, or Sync drivers. Supports unique job guards to prevent duplicate execution.',
       'tags'=>['QueueManager.php','Worker.php','DatabaseDriver.php','RedisDriver.php']],
      ['icon'=>'🕑','title'=>'Task Scheduler','color'=>'amber',
       'desc'=>"Cron-style task scheduling with a fluent PHP API. Register recurring tasks and let the Scheduler evaluate what's due on every tick.",
       'tags'=>['Scheduler.php','ScheduledTask.php','Schedule.php']],
      ['icon'=>'🖼','title'=>'View Engine','color'=>'blue',
       'desc'=>'Section-based PHP template engine with layout inheritance. Compose pages from named sections injected into shared layouts.',
       'tags'=>['View.php','layouts/main.php','Components/']],
      ['icon'=>'🔐','title'=>'Security','color'=>'emerald',
       'desc'=>'Built-in CSRF token generation and validation on every state-changing request. Encryption helpers protect sensitive data.',
       'tags'=>['CSRF.php','Encrypter.php','Session.php']],
      ['icon'=>'⚡','title'=>'Redis Integration','color'=>'red',
       'desc'=>'Clean Redis connection layer with a configurable driver. Powers the Queue system and any custom caching needs.',
       'tags'=>['RedisConnection.php','RedisConnectionConfig.php','Not implemented yet']],
      ['icon'=>'⚙','title'=>'Config & Environment','color'=>'violet',
       'desc'=>'.env-based environment loading with per-domain config files (app, database, queue). Backup env support included.',
       'tags'=>['Environment.php','Config.php','.env','app.php']],
      ['icon'=>'📁','title'=>'File & Asset Helpers','color'=>'amber',
       'desc'=>'FileReader/FileWriter abstractions for I/O. AssetManager serves versioned static URLs. Logger writes structured entries to Storage/Logs.',
       'tags'=>['FileReader.php','FileWriter.php','AssetManager.php','Logger.php']],
    ];
    $tagCls = [
      'blue'   =>'bg-blue-50 border-blue-200 text-blue-600 dark:bg-blue-950/40 dark:border-blue-800/50 dark:text-blue-400',
      'emerald'=>'bg-emerald-50 border-emerald-200 text-emerald-700 dark:bg-emerald-950/40 dark:border-emerald-800/50 dark:text-emerald-400',
      'violet' =>'bg-violet-50 border-violet-200 text-violet-700 dark:bg-violet-950/40 dark:border-violet-800/50 dark:text-violet-400',
      'amber'  =>'bg-amber-50 border-amber-200 text-amber-700 dark:bg-amber-950/40 dark:border-amber-800/50 dark:text-amber-400',
      'red'    =>'bg-red-50 border-red-200 text-red-600 dark:bg-red-950/40 dark:border-red-800/50 dark:text-red-400',
    ];
    $iconBg = [
      'blue'   =>'bg-blue-50 dark:bg-blue-950/50',
      'emerald'=>'bg-emerald-50 dark:bg-emerald-950/50',
      'violet' =>'bg-violet-50 dark:bg-violet-950/50',
      'amber'  =>'bg-amber-50 dark:bg-amber-950/50',
      'red'    =>'bg-red-50 dark:bg-red-950/50',
    ];
    foreach ($modules as $m): ?>
    <div class="bg-white dark:bg-[#161B22] p-6 flex flex-col gap-3 hover:bg-slate-50 dark:hover:bg-[#1C2128] transition-colors">
      <div class="w-9 h-9 rounded-lg flex items-center justify-center text-base <?= $iconBg[$m['color']] ?>">
        <?= $m['icon'] ?>
      </div>
      <div>
        <p class="font-mono font-bold text-[0.88rem] text-slate-900 dark:text-slate-100 mb-1"><?= $m['title'] ?></p>
        <p class="text-[0.8rem] text-slate-500 dark:text-slate-400 leading-relaxed"><?= $m['desc'] ?></p>
      </div>
      <div class="flex flex-wrap gap-1.5 mt-auto">
        <?php foreach ($m['tags'] as $tag): ?>
        <span class="font-mono text-[0.63rem] px-1.5 py-0.5 rounded border <?= $tagCls[$m['color']] ?>"><?= $tag ?></span>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<hr class="border-slate-100 dark:border-slate-800">

<!-- FEATURES -->
<section class="max-w-5xl mx-auto px-6 py-20">

  <p class="font-mono text-[0.7rem] uppercase tracking-widest text-blue-500 dark:text-blue-400 mb-2">// highlights</p>
  <h2 class="font-mono font-bold text-2xl sm:text-3xl text-slate-900 dark:text-slate-50 mb-3">Built-in Features</h2>
  <p class="text-sm text-slate-500 dark:text-slate-400 max-w-lg mb-10">
    Everything you need to build a modern PHP application, nothing you don't.
  </p>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php
    $features = [
      ['🔀','Named Routes',    'Compile dynamic URL patterns at boot and generate URLs from route names anywhere in the app.','blue'],
      ['🧱','MVC Pattern',     'Controllers, Models, and Views with clean separation enforced by the directory structure.','emerald'],
      ['💾','Query Builder',   'Chain where, join, and aggregate clauses — validated SQL, never raw string concatenation.','emerald'],
      ['📋','Job Queues',      'Push work off the request cycle to Database, Redis, or in-process Sync drivers.','violet'],
      ['⏱','Task Scheduling', 'Define recurring cron jobs in PHP with a readable fluent API, no crontab editing needed.','amber'],
      ['🔐','CSRF Protection', 'Auto-generated tokens validated on every POST/PUT/DELETE request out of the box.','emerald'],
      ['🔑','Encryption',      'Symmetric encryption for sensitive data with the Encrypter utility.','emerald'],
      ['⚡','Redis Driver',    'First-class Redis connection for queue back-end or custom caching use cases.','red'],
      ['🖼','Template Sections','Layout inheritance via named sections — styles, content, footer, scripts — in plain PHP.','blue'],
      ['📂','Asset Pipeline',  'Versioned static asset URLs via AssetManager; Tailwind CSS compiled output included.','amber'],
      ['📝','Structured Logging','Timestamped log entries written to Storage/Logs for debugging and monitoring.','violet'],
      ['🛡','Route Middleware','Attach middleware groups per route or per route group from a central registration file.','blue'],
    ];
    $dotCls = [
      'blue'   =>'bg-blue-100 text-blue-500 dark:bg-blue-950/60 dark:text-blue-400',
      'emerald'=>'bg-emerald-100 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400',
      'violet' =>'bg-violet-100 text-violet-600 dark:bg-violet-950/60 dark:text-violet-400',
      'amber'  =>'bg-amber-100 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400',
      'red'    =>'bg-red-100 text-red-500 dark:bg-red-950/60 dark:text-red-400',
    ];
    foreach ($features as [$icon,$title,$desc,$color]): ?>
    <div class="flex gap-3 items-start">
      <div class="flex-shrink-0 w-8 h-8 rounded-md flex items-center justify-center text-sm <?= $dotCls[$color] ?>">
        <?= $icon ?>
      </div>
      <div>
        <p class="font-mono font-semibold text-[0.82rem] text-slate-900 dark:text-slate-100 mb-0.5"><?= $title ?></p>
        <p class="text-[0.78rem] text-slate-500 dark:text-slate-400 leading-relaxed"><?= $desc ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<hr class="border-slate-100 dark:border-slate-800">

<!-- FILE TREE -->
<section class="max-w-5xl mx-auto px-6 py-20" id="structure">

  <p class="font-mono text-[0.7rem] uppercase tracking-widest text-blue-500 dark:text-blue-400 mb-2">// file structure</p>
  <h2 class="font-mono font-bold text-2xl sm:text-3xl text-slate-900 dark:text-slate-50 mb-3">Project Layout</h2>
  <p class="text-sm text-slate-500 dark:text-slate-400 max-w-lg mb-10">
    A predictable directory convention so you always know where everything lives.
  </p>

  <div class="rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800">
    <!-- Traffic lights header -->
    <div class="flex items-center gap-2 px-4 py-3 bg-slate-100 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800">
      <span class="w-3 h-3 rounded-full bg-red-400"></span>
      <span class="w-3 h-3 rounded-full bg-amber-400"></span>
      <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
      <span class="ml-2 font-mono text-[0.7rem] text-slate-400 dark:text-slate-500">NM Base Framework /</span>
    </div>
    <!-- Tree body -->
    <div class="bg-white dark:bg-[#161B22] px-6 py-5 font-mono text-[0.75rem] leading-7 overflow-x-auto">
      <?php
      $rows = [
        ['dir' ,'App/',         ''],
        ['conn','│  └──', '<span class="text-emerald-600 dark:text-emerald-400">Controllers/HomeController.php</span>   <span class="text-slate-300 dark:text-slate-700">→ Application controllers</span>'],
        ['dir' ,'Config/',      ''],
        ['conn','│  ├──', '<span class="text-violet-500 dark:text-violet-400">.env</span>                               <span class="text-slate-300 dark:text-slate-700">→ Environment variables</span>'],
        ['conn','│  ├──', '<span class="text-violet-500 dark:text-violet-400">app.php · database.php · job.php</span>   <span class="text-slate-300 dark:text-slate-700">→ Domain config files</span>'],
        ['conn','│  └──', '<span class="text-violet-500 dark:text-violet-400">secret.php</span>                        <span class="text-slate-300 dark:text-slate-700">→ Keys &amp; secrets</span>'],
        ['dir' ,'Core/',        ''],
        ['conn','│  ├──', '<span class="text-emerald-600 dark:text-emerald-400">Autoloader.php</span>                    <span class="text-slate-300 dark:text-slate-700">→ PSR-style class autoloading</span>'],
        ['conn','│  ├──', '<span class="text-blue-500 dark:text-blue-400">Database/</span>                          <span class="text-slate-300 dark:text-slate-700">→ QueryBuilder + Builders + Validators</span>'],
        ['conn','│  ├──', '<span class="text-blue-500 dark:text-blue-400">Queue/</span>                             <span class="text-slate-300 dark:text-slate-700">→ Jobs, Worker, Drivers (DB · Redis · Sync)</span>'],
        ['conn','│  ├──', '<span class="text-blue-500 dark:text-blue-400">Routing/</span>                           <span class="text-slate-300 dark:text-slate-700">→ Router, Route, Request, Response</span>'],
        ['conn','│  ├──', '<span class="text-blue-500 dark:text-blue-400">Scheduler/</span>                         <span class="text-slate-300 dark:text-slate-700">→ Cron-style task scheduling</span>'],
        ['conn','│  ├──', '<span class="text-blue-500 dark:text-blue-400">Security/</span>                          <span class="text-slate-300 dark:text-slate-700">→ CSRF, Encrypter</span>'],
        ['conn','│  ├──', '<span class="text-blue-500 dark:text-blue-400">System/</span>                            <span class="text-slate-300 dark:text-slate-700">→ Config, Environment, Session</span>'],
        ['conn','│  ├──', '<span class="text-blue-500 dark:text-blue-400">Redis/</span>                             <span class="text-slate-300 dark:text-slate-700">→ Redis connection driver</span>'],
        ['conn','│  └──', '<span class="text-blue-500 dark:text-blue-400">ViewEngine/</span>                        <span class="text-slate-300 dark:text-slate-700">→ Section-based template engine</span>'],
        ['dir' ,'Public/',      ''],
        ['conn','│  ├──', '<span class="text-emerald-600 dark:text-emerald-400">index.php</span>                         <span class="text-slate-300 dark:text-slate-700">→ Application entry point</span>'],
        ['conn','│  └──', '<span class="text-blue-500 dark:text-blue-400">Assets/</span>                            <span class="text-slate-300 dark:text-slate-700">→ images · scripts · styles</span>'],
        ['dir' ,'Resources/',   ''],
        ['conn','│  ├──', '<span class="text-blue-500 dark:text-blue-400">Layouts/</span>                           <span class="text-slate-300 dark:text-slate-700">→ Shared page layouts (main, error)</span>'],
        ['conn','│  ├──', '<span class="text-blue-500 dark:text-blue-400">Views/</span>                             <span class="text-slate-300 dark:text-slate-700">→ Page-level templates</span>'],
        ['conn','│  ├──', '<span class="text-blue-500 dark:text-blue-400">Components/</span>                        <span class="text-slate-300 dark:text-slate-700">→ Reusable UI partials</span>'],
        ['conn','│  └──', '<span class="text-blue-500 dark:text-blue-400">Parts/</span>                             <span class="text-slate-300 dark:text-slate-700">→ Structural partials (footer…)</span>'],
        ['dir' ,'Routes/',      ''],
        ['conn','│  ├──', '<span class="text-emerald-600 dark:text-emerald-400">public.php · dashboard.php</span>        <span class="text-slate-300 dark:text-slate-700">→ Route definitions by context</span>'],
        ['conn','│  ├──', '<span class="text-emerald-600 dark:text-emerald-400">middlewares.php</span>                   <span class="text-slate-300 dark:text-slate-700">→ Global middleware registration</span>'],
        ['conn','│  └──', '<span class="text-emerald-600 dark:text-emerald-400">assets.php · installation.php</span>     <span class="text-slate-300 dark:text-slate-700">→ Special-purpose route groups</span>'],
        ['dir' ,'Storage/',     ''],
        ['conn','   ├──', '<span class="text-slate-400 dark:text-slate-500">Logs/app.log</span>                      <span class="text-slate-300 dark:text-slate-700">→ Runtime application logs</span>'],
        ['conn','   ├──', '<span class="text-slate-400 dark:text-slate-500">Backup/</span>                           <span class="text-slate-300 dark:text-slate-700">→ Env &amp; config backups</span>'],
        ['conn','   └──', '<span class="text-slate-400 dark:text-slate-500">Files/</span>                            <span class="text-slate-300 dark:text-slate-700">→ User-generated or static assets</span>'],
      ];
      foreach ($rows as [$type,$prefix,$content]):
        if ($type === 'dir'): ?>
        <div class="flex items-center whitespace-nowrap">
          <span class="text-blue-600 dark:text-blue-400 font-bold"><?= $prefix ?></span>
        </div>
        <?php else: ?>
        <div class="flex items-center gap-1 whitespace-nowrap">
          <span class="text-slate-300 dark:text-slate-700 select-none"><?= $prefix ?></span>
          <span><?= $content ?></span>
        </div>
        <?php endif;
      endforeach; ?>
    </div>
  </div>
</section>

<hr class="border-slate-100 dark:border-slate-800">

<!-- CTA / LINKS BANNER -->
<section class="max-w-5xl mx-auto px-6 py-16 flex flex-col sm:flex-row items-center justify-between gap-6">
  <div>
    <p class="font-mono font-bold text-lg text-slate-900 dark:text-slate-100">Ready to get started?</p>
    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Clone the repo and make it more useful.</p>
  </div>
  <div class="flex flex-wrap gap-3">
    <a href="https://github.com/nooreddinemaiza/nm-base-framework" target="_blank" rel="noopener"
       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md font-mono text-[0.82rem] font-medium bg-slate-900 text-white hover:bg-slate-700 transition-colors dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white">
      <svg class="w-4 h-4" viewBox="0 0 16 16" fill="currentColor"><path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.013 8.013 0 0 0 16 8c0-4.42-3.58-8-8-8Z"/></svg>
      View on GitHub
    </a>
  </div>
</section>

<?php
$view->endSection();

$view->section('footer');
$view->inc('partials', 'footer.php');
$view->endSection();

$view->section('scripts');
?>
<script>
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      e.preventDefault();
      const t = document.querySelector(a.getAttribute('href'));
      if (t) t.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });
</script>
<?php
$view->endSection();