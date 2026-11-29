<?php
function card_valid($d){return trim($d['cardName']??'')!=='' && strlen($d['cardName'])<=100 && trim($d['cardType']??'')!=='' && strlen($d['cardType'])<=100 && is_numeric($d['cardValue']??null) && is_finite((float)$d['cardValue']) && $d['cardValue']>0 && filter_var($d['points']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]])!==false;}
function customer_valid($d){foreach(['userName','firstName','lastName'] as $k){if(trim($d[$k]??'')===''||strlen($d[$k])>100)return false;}return strlen($d['password']??'')>=6 && strlen($d['password'])<=72;}
