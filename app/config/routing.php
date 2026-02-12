<?php

//Alkev Stok
App::get('/');
App::get('/alkevstok/index', true);
App::get('/alkevstok/login', false);
App::get('/alkevstok/logout', false);
App::get('/alkevstok/malzemeler', true);
App::get('/alkevstok/kisiler', true);
App::get('/alkevstok/stok', true);
App::get('/alkevstok/kisi/([\d]+)', true);
App::get('/alkevstok/editadmin/([\d]+)', true);

App::get('/alkevstok/adminekle', true);

App::get('/alkevstok/editmalzeme/([\d]+)', true);

App::get('/alkevstok/deletemalzeme/([\d]+)', true);
App::get('/alkevstok/deleteupdatemalzeme/([\d]+)', true);
App::get('/alkevstok/deletekisi/([\d]+)', true);
App::get('/alkevstok/deletestok/([\d]+)',true);
App::get('/alkevstok/deleteadmin/([\d]+)',true);
App::get('/alkevstok/deletestokkisi/([\d]+)',true);
App::get('/alkevstok/stoktopdf',true);


App::post('/alkevstok/login', false);

App::post('/alkevstok/addadmin',true);

App::post('/alkevstok/addmalzeme',true);

App::post('/alkevstok/addkisi',true);

App::post('/alkevstok/addstok/([\d]+)',true);

App::post('/alkevstok/updatemalzemeler/([\d]+)',true);
App::post('/alkevstok/updateadmin/([\d]+)',true);


?>