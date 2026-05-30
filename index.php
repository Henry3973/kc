<?php
date_default_timezone_set('Asia/Shanghai');
$h = date('H');
$m = date('i');
$s = date('s');
$Y = date('Y');
$M = date('n');
$D = date('j');
$wd = ['日','一','二','三','四','五','六'][date('w')];
?><!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<meta http-equiv="refresh" content="1">
<title>Kindle 时钟 · 北京时间</title>
<style>
  *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
  html, body {
    width:100%; height:100%; background:#fff; color:#111;
    font-family:"Helvetica Neue",Helvetica,Arial,"PingFang SC","Microsoft YaHei",sans-serif;
    overflow:hidden; user-select:none;
    -webkit-user-select:none; -webkit-text-size-adjust:100%;
  }
  body { display:table; width:100%; height:100%; }
  .c { display:table-cell; vertical-align:middle; text-align:center; }
  .t { font-size:28vw; font-weight:200; line-height:1; letter-spacing:-0.02em; }
  .t span { font-weight:100; opacity:0.35; }
  .d { margin-top:4vh; font-size:5vw; font-weight:300; letter-spacing:0.08em; }
  .w { font-size:4vw; font-weight:400; opacity:0.45; margin-top:0.5vh; }
  .f { position:fixed; bottom:2vh; left:0; width:100%; text-align:center;
       font-size:2.5vw; opacity:0.18; }
  @media(orientation:landscape){ .t{font-size:18vw} .d{font-size:3.5vw;margin-top:1.5vh} .w{font-size:3vw} .f{font-size:1.8vw} }
  @media(min-width:1000px){ .t{font-size:22vw} .d{font-size:4.5vw} .w{font-size:3.5vw} .f{font-size:2vw} }
</style>
</head>
<body>
<div class="c">
  <div class="t"><?=$h?><span>:</span><?=$m?><span>:</span><?=$s?></div>
  <div class="d"><?=$Y?>年<?=$M?>月<?=$D?>日</div>
  <div class="w">星期<?=$wd?></div>
</div>
<div class="f">Kindle Clock · Beijing</div>
</body>
</html>
