<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
?>
<div class="page-title-row cart-title-row container"><h1 id="page-title">Корзина</h1></div>
<section class="page-hero container" aria-labelledby="page-title"><p>Позиции и количество для счёта или коммерческого предложения. Без регистрации.</p></section>
<section class="cart-empty container internal-section" id="cart-empty">
  <h2>Корзина пуста</h2>
  <p>Найдите позицию по артикулу, добавьте список артикулов или перейдите в популярное направление.</p>
  <form class="catalog-search-form" action="/search/" role="search"><input type="search" name="q" placeholder="Артикул или название" required aria-label="Поиск по пустой корзине"><button class="button button-primary" type="submit">Найти</button></form>
  <div class="kit-actions"><button class="button button-secondary" type="button" data-add-list-open>Добавить список</button></div>
</section>
<section class="internal-section container" id="cart-empty-directions" aria-labelledby="empty-directions-title">
  <div class="section-heading"><div><h2 id="empty-directions-title">Популярные направления</h2></div></div>
  <div class="catalog-secondary"><a href="/catalog/optical-components/"><span class="secondary-copy"><strong>Оптические компоненты</strong></span></a><a href="/catalog/optomechanics/"><span class="secondary-copy"><strong>Оптомеханика</strong></span></a><a href="/catalog/scientific-systems/"><span class="secondary-copy"><strong>Научные системы</strong></span></a></div>
</section>
