"use strict";
/*!
 * content.js
 * version --- 1.0.0
 *
*/var App=App||{};$((function($){var v01,v02;$("#js-movie01-video").length>0&&(v01=document.getElementById("js-movie01-video"),$("#js-movie01").addClass("is-setuped")),$("#js-movie02-video").length>0&&(v02=document.getElementById("js-movie02-video"),$("#js-movie02").addClass("is-setuped")),App.playVideo=function(_vid){$("#js-movie"+_vid).hasClass("is-setuped")&&(v01.pause(),v02.pause(),eval("v"+_vid).play(),eval("v"+_vid).controls=!0,$("#js-movie"+_vid).removeClass("is-setuped"))}}));