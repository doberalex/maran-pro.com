$(document).ready(function(){

  var quantity;
  var pay;

  /*List*/
  function Category(){
    if($("div").is(".hidden-list")) {
      $.each( $('.hidden-list'), function( ) {
        ga('ec:addImpression', {
          'id': $(this).data("id"),
          'name': $(this).data("name"),
          'category': $(this).data("category"),
          'price': $(this).data("price"),
          'list': 'List',
        });
      });

      ga('send', 'pageview');
    }
  }

  setTimeout(Category, 1000);

  /*Detail*/
  function Item(){
    if($("div").is(".hidden-item")) {
      ga('ec:addProduct', {
        'id': $(".hidden-item").data("id"),
        'name': $(".hidden-item").data("name"),
        'category': $(".hidden-item").data("category"),
        'price': $(".hidden-item").data("price"),
      });
  		ga('ec:setAction', 'detail');
      ga('send', 'pageview');
    }
  }

  setTimeout(Item, 1000);

  /*Click item*/
  $(".item-click").click(function(){
    ga('ec:addProduct', {
      'id': $(this).data("id"),
      'name': $(this).data("name"),
      'category': $(this).data("category"),
      'price': $(this).data("price")
    });
    ga('ec:setAction', 'click', {list: 'List'});
    ga('send', 'event', 'UX', 'click', 'List');
  });

  /*Add to Cart*/
  $(".item-add").click(function(){

    if($(".item-num-input").val()) {
      quantity = $(".item-num-input").val();
    } else {
      quantity = 1;
    }

    ga('ec:addProduct', {
      'id': $(this).data("id"),
      'name': $(this).data("name"),
      'category': $(this).data("category"),
      'price': $(this).data("price"),
      'quantity': quantity
    });
    ga('ec:setAction', 'add');
    ga('send', 'event', 'UX', 'click', 'Add to cart');
  });

  /*Remove to Cart*/
  $(".item-remove").click(function(){
    ga('ec:addProduct', {
      'id': $(this).data("id"),
      'name': $(this).data("name"),
      'category': $(this).data("category"),
      'price': $(this).data("price"),
      'quantity': $(this).data("quantity")
    });
    ga('ec:setAction', 'remove');
    ga('send', 'event', 'UX', 'click', 'Remove to cart');
  });

  /*Step1*/
  $(".step1").click(function(){
    $.each( $('.hidden-cart'), function( ) {
      ga('ec:addProduct', {
        'id': $(this).data("id"),
        'name': $(this).data("name"),
        'category': $(this).data("category"),
        'price': $(this).data("price"),
        'quantity': $(this).data("quantity")
      });
    });
    ga('ec:setAction','checkout', {'step': 1});
    ga('send', 'pageview');
  });

  /*Step2*/
  $(".step2").click(function(){
    if($("input:checked[name='PAY_SYSTEM_ID']").val()=="8") {
      pay = " Sofort";
    }else if ($("input:checked[name='PAY_SYSTEM_ID']").val()=="10") {
      pay = "Visa";
    } else {
      pay = "PayPal";
    }
    $.each( $('.hidden-cart'), function( ) {
      ga('ec:addProduct', {
        'id': $(this).data("id"),
        'name': $(this).data("name"),
        'category': $(this).data("category"),
        'price': $(this).data("price"),
        'quantity': $(this).data("quantity")
      });
    });
    ga('ec:setAction','checkout', {'step': 2,'option': pay});
    ga('send', 'pageview');
  });

  /*Step3*/
  $(".step3").click(function(){
    $.each( $('.hidden-cart'), function( ) {
      ga('ec:addProduct', {
        'id': $(this).data("id"),
        'name': $(this).data("name"),
        'category': $(this).data("category"),
        'price': $(this).data("price"),
        'quantity': $(this).data("quantity")
      });
    });
    ga('ec:setAction','checkout', {'step': 3});
    ga('send', 'pageview');
  });

  /*Step4*/
  $(".step4").click(function(){
    $.each( $('.hidden-cart'), function( ) {
      ga('ec:addProduct', {
        'id': $(this).data("id"),
        'name': $(this).data("name"),
        'category': $(this).data("category"),
        'price': $(this).data("price"),
        'quantity': $(this).data("quantity")
      });
    });
    ga('ec:setAction', 'purchase', {
      'id': $(".order").data("id"),
      'affiliation': 'Maran',
      'revenue': $(".order").data("revenue"),
      'tax': $(".order").data("tax"),
    });
    ga('send', 'pageview');
  });

})
