var map,
    marker = false,
    shippingLocation = "",
    shippingLocationKM = "4 km",
    distinationPlaceIdKM = "",
    siomai_pack = "",
    empanada_pack = "",
    shippingRate = 10.00,
    shipping = 0,
    fadeTime = 300,
    subtotal = 0,
    filling = "assorted";

recalculateCart();

$('#delivery_mode').change( function() {
  var val = $(this).val();
  if(val == "PICKUP"){
    $(".map_marker").hide();
  }else{
    $(".map_marker").show();
  }
  recalculateCart();
});

$('input[type=radio][name=empanada]').on('change', function() {
  var val = $(this).val();
  console.log(val)
   if(val == "assorted"){
     $(".flavor").hide();
     filling = "assorted";
   }else{
     $(".flavor").show();
     filling = "single";
   }
});

$('#payment_mode').change( function() {
  var val = $(this).val();
  if(val == "CASH ON DELIVERY (COD)" || val == "CASH ON PICKUP (COP)"){
    $(".pay_online").hide();
  }else{
    $(".pay_online").show();
    $(".payonline").hide();
    $("#valpaymentmode").text(val);
    if(val == "GCASH"){
      $("#pgcash").show();
    }

    if(val == "BANK TRANSFER BPI"){
      $("#pbpi").show();
    }

    if(val == "BANK TRANSFER BDO"){
      $("#pbdo").show();
    }
  }
});


$('#sel_siomai').change( function() {
    var val = ($(this).val()).split("_");
    siomai_pack = val[0];
    console.log(val);
    $("#p_qty").text(val[2]);
    $("#p_pc").text(parseInt(val[2] * 20));
    $("#p_price").text(val[1]);
    $("#p_save").text(val[5]);
    updateQuantity($("#p_qty_dis"));
});

$('#sel_empanada').change( function() {
    var val = ($(this).val()).split("_");
    empanada_pack = val[0];
    console.log(val);
    $("#e_qty").text(val[2]);
    $("#e_pc").text(parseInt(val[2] * 10));
    $("#e_price").text(val[1]);
    $("#e_save").text(val[5]);
    updateQuantity($("#e_qty_dis"));
});

/* Assign actions */
$('.product-quantity input').change( function() {
  updateQuantity(this);
});

$('.product-removal button').click( function() {
    var id = this.id;
    if(id == "rmSiomai"){
        siomai_pack = "";
    }else{
        empanada_pack = "";
    }
    removeItem(this);
});


/* Recalculate cart */
function recalculateCart()
{

  subtotal = 0;

  var shipmode = $("#delivery_mode").val();
  /* Sum up row totals */
  $('.product').each(function () {
    subtotal += parseFloat($(this).children('.product-line-price').text());
  });

  var sk = shippingLocationKM.replace(" km","");
  var sk0 = sk.replace(",","");
  if(shipmode == "PICKUP"){
    shippingRate = 0;
  }else{
    if(shippingLocationKM.includes("km")){
      var sk1 = parseFloat(sk0);
      if(sk1 > 4){
          shippingRate = (sk1 - 4) * 10;
          shippingRate += 50;
      }else{
          shippingRate = 50;
      }
    }else{
      shippingRate = 50;
    }

    $("#skKm").text(shippingLocationKM);
    shipping = (shippingRate);
    $('#skKm2').text(moneyFormat(shipping));
    $("#shippingtotal").val(shipping);

  }


  /* Calculate totals */
  shipping = (subtotal > 0 ? shippingRate : 0);
  var total = subtotal  + shipping;

  /* Update totals display */
  $('.totals-value').fadeOut(fadeTime, function() {
    $('#cart-subtotal').html(moneyFormat(subtotal));
    //$('#cart-tax').html(moneyFormat(tax));
    $('#cart-shipping').html(moneyFormat(shipping));
    $('#cart-total').html(moneyFormat(total));
    if(total == 0){
      $('.checkout').fadeOut(fadeTime);
       $('.totals-value').fadeIn(fadeTime);
    }else{
      $('.checkout').fadeIn(fadeTime);
    }
    $('.totals-value').fadeIn(fadeTime);
  });
}


/* Update quantity */
function updateQuantity(quantityInput)
{
  /* Calculate line price */
  var productRow = $(quantityInput).parent().parent();
  var price = parseFloat(productRow.children('.product-price').text());
  var quantity = $(quantityInput).val();
  var linePrice = price * quantity;

  /* Update line price display and recalc cart totals */
  productRow.children('.product-line-price').each(function () {
    $(this).fadeOut(fadeTime, function() {
      $(this).text(linePrice.toFixed(2));
      recalculateCart();
      $(this).fadeIn(fadeTime);
    });
  });
}


/* Remove item from cart */
function removeItem(removeButton)
{
  /* Remove row from DOM and recalc cart total */
  var productRow = $(removeButton).parent().parent();
  productRow.slideUp(fadeTime, function() {
    productRow.remove();
    recalculateCart();
  });
}

function moneyFormat(price) {
    const pieces = parseFloat(price).toFixed(2).split('')
    let ii = pieces.length - 3
    while ((ii-=3) > 0) {
      pieces.splice(ii, 0, ',')
    }
    return pieces.join('')
}

function openNav() {
    document.getElementById("map").style.width = "100%";
}

function closeNav() {
    document.getElementById("map").style.width = "0%";
}

$("#txtShipping").on("click", function (){
    $("#searchLocation").focus();
    openNav();
    initMap();
});

$("#btnSetLocation").on("click", function (){
    $("#txtShipping").val(shippingLocation);
    recalculateCart();
    //map = null;
    closeNav();
});

function initMap() {

    var map = new google.maps.Map(document.getElementById('map-canvas'), {
      mapTypeControl: false,
      center: {lat: 14.659121, lng: 120.992634},
      zoom: 15
    });

    var contentString = '<p>118 D. Arellano, Bagong Barrio West, Caloocan,  Metro Manila, Philippines, PH 1401</p>';
			   //
	   var image = "https://i.imgur.com/54Qzfbd.png";

	 var infowindow = new google.maps.InfoWindow({
		 content: contentString,
		  maxWidth: 200
		 });
	  var marker = new google.maps.Marker({
		  map: map,
		  position: {lat: 14.659121, lng: 120.992634},
		   icon: image,
		});

		  infowindow.open(map, marker);
		  marker.addListener('click', function() {
			  infowindow.open(map, marker);
		  });

    new AutocompleteDirectionsHandler(map);
  }

  /**
   * @constructor
   */
  function AutocompleteDirectionsHandler(map) {
    this.map = map;
    this.originPlaceId = "ChIJsRExb4O2lzMRPD0kP6mBuzs";
    this.destinationPlaceId = null;
    this.travelMode = 'DRIVING';
    this.directionsService = new google.maps.DirectionsService;
    this.directionsRenderer = new google.maps.DirectionsRenderer;
    this.directionsRenderer.setMap(map);

    //var originInput = document.getElementById('origin-input');
    var destinationInput = "";
    if(shippingLocation != ""){
       // destinationInput = shippingLocation;
        //this.distinationPlaceId = distinationPlaceIdKM;
        $("#overlayMap").append('<input id="destination-input" class="controls" type="text" value="'+shippingLocation+'" placeholder="Enter a destination location">');
        destinationInput = document.getElementById('destination-input');
    }else{
        destinationInput = document.getElementById('destination-input');
    }

    console.log(destinationInput);
    var destinationAutocomplete =
        new google.maps.places.Autocomplete(destinationInput);
    // Specify just the place data fields that you need.
    destinationAutocomplete.setFields(['place_id','name']);

    this.setupPlaceChangedListener(destinationAutocomplete, 'DEST');

    this.map.controls[google.maps.ControlPosition.TOP_LEFT].push(
        destinationInput);
  }


  AutocompleteDirectionsHandler.prototype.setupPlaceChangedListener = function(
      autocomplete, mode) {
    var me = this;
    autocomplete.bindTo('bounds', this.map);

    autocomplete.addListener('place_changed', function() {
      var place = autocomplete.getPlace();
      shippingLocation = place.name;
      if (!place.place_id) {
        window.alert('Please select an option from the dropdown list.');
        return;
      }
      if (mode === 'ORIG') {
        me.originPlaceId = place.place_id;
      } else {
        me.destinationPlaceId = place.place_id;
      }
      me.route();
    });
  };

  AutocompleteDirectionsHandler.prototype.route = function() {
    if (!this.originPlaceId || !this.destinationPlaceId) {
      return;
    }
    var me = this;

    this.directionsService.route(
        {
          origin: {'placeId': this.originPlaceId},
          destination: {'placeId': this.destinationPlaceId},
          travelMode: "DRIVING"
        },
        function(response, status) {
          if (status === 'OK') {
            me.directionsRenderer.setDirections(response);
            var directionsData = response.routes[0].legs[0]; // Get data about the mapped route
            if (!directionsData) {
                window.alert('Directions request failed');
                $("#btnSetLocation").hide();
                return;
            }
            else {
                $("#btnSetLocation").show();
                shippingLocationKM = directionsData.distance.text;
                document.getElementById('msg').innerHTML = "Delivery distance is " + directionsData.distance.text + " (" + directionsData.duration.text + ").";
            }
          } else {
            $("#btnSetLocation").hide();
            window.alert('Directions request failed due to ' + status);
          }
        });
  };

  function checkout(){
    $("#complete_name").focus();
    var params = [],
        product = [],
        transaction = [],
        landmark = $("#txtLandmark").val(),
        shipmode = $("#delivery_mode").val();


    if($('#sel_siomai').length > 0){
        var val = ($("#sel_siomai").val()).split("_");
        siomai_pack = val[0];
        var ex = siomai_pack.split(".");
        var qty = $("#p_qty_dis").val();
        if(parseInt(qty) == 0){
          product.push({
              item: "",
              pack: "",
              qty: "",
              price: ""
          });
        }else{
          product.push({
                  item: "FROZEN SIOMAI PACK - "+(ex[0]+" "+ex[1]+" "+ex[2]).toUpperCase(),
                  pack: (ex[0]+" "+ex[1]+" "+ex[2]).toUpperCase(),
                  qty: qty,
                  price: val[1]
          });
        }
    }

    if($('#sel_empanada').length > 0){
        var val = ($("#sel_empanada").val()).split("_");
        empanada_pack = val[0];
        var ex = empanada_pack.split(".");

        var qty = $("#e_qty_dis").val();
        if(parseInt(qty) == 0){
          product.push({
              item: "",
              pack: "",
              qty: "",
              price: ""
          });
        }else{

          var it = "EMPANADA ESPECIALE - "+(ex[0]+" "+ex[1]);
          if(filling == "assorted"){
            it +=  " Assorted Filling";
          }else{
            it +=  " Single Filling ("+$("#sel_empanada_flavor").val()+")";
          }

          product.push({
                  item: it.toUpperCase(),
                  pack: (ex[0]+" "+ex[1]).toUpperCase(),
                  qty: qty,
                  price: val[1]
          });
        }
    }

    if(product[1] == undefined){
      product.push({
        item: "",
        pack: "",
        qty: "",
        price: ""
      });
    }



    if(shipmode == "DELIVERY" && shippingLocation == ""){
      alert("Please provide delivery location..");
    } else if(shipmode == "DELIVERY" && landmark == ""){
      alert("Please provide nearest landmark..");
    }else{

        transaction = {
            product: product,
            subtotal : subtotal,
            shipping: {
                shipmode: shipmode,
                address: shippingLocation,
                distance: shippingLocationKM,
                landmark: landmark,
                fee : shipping
            }
        }

        $(".shopping-cart").hide();
        $(".checkout-page").show();
        console.log(transaction)
        var tbl_data = "";
        var totals = 0;
        for(var i in transaction.product){
            var pr = transaction.product[i];

            if(pr.item != ""){
              var totall = parseFloat(pr.price) * parseInt(pr.qty);
              tbl_data += "<tr><td with='auto'><b>"+pr.item+"</b><br>"+pr.qty+" x "+moneyFormat(pr.price)+"</td><td style='text-align: right; width: 110px;'>"+moneyFormat(totall)+"</td></tr>";
            }

        }
        $(".product_table tbody").append(tbl_data);
        totals += transaction.subtotal + transaction.shipping.fee;

        var tfoot = "";
        if(shipmode == "PICKUP"){
          $("#drAddress").hide();
          $("#drAddress").text("");
        }else{
          tfoot +="<tr><td style='text-align: right; border-top: 1px solid #444 ;'>Subtotal</td><td style='border-top: 1px solid #444 ;'>"+moneyFormat(transaction.subtotal)+"</td><tr>";
          tfoot += "<tr><td>Delivery Fee</td><td>"+moneyFormat(transaction.shipping.fee)+"</td></tr>";
          $("#drAddress").show();
          $("#drAddress").text("Delivery Address: "+transaction.shipping.address);
        }

        tfoot += "<tr><td style='text-align: right; border-top: 1px solid #444 ;'>Grand Total</td><td style='border-top: 1px solid #444 ;'><b>₱ "+moneyFormat(totals)+"</b></td></tr>";
        $(".product_table tfoot").append(tfoot);


        $("#commplete_name").focus();
        $("#data").val(JSON.stringify(transaction));
    }
  }

    $("#saveForm").submit(function(e){
      e.preventDefault(); // avoid to execute the actual submit of the form.
      if($("#complete_name").val() !=""){
        if($("#phone_number").val() == "+63##########"){
          alert("Please enter a valid phone number");
        }else{

          $("#btnSubmit").attr("disabled", true);
          $(this).find("button[type='submit']").prop('disabled',true);
          $('#btnSubmit').text("PROCESSING ORDER...");
          var form = $(this);
          var url = form.attr('action');
          $.ajax({
                type: "POST",
                url: url,
                data: form.serialize(), // serializes the form's elements.
                success: function(data)
                {
                    if(data.status == "ok"){
                      var pmode = "";
                      var val = $('#payment_mode').val();
                      if(val == "GCASH"){
                        pmode = "pgcash";
                      }

                      if(val == "BANK TRANSFER BPI"){
                        pmode = "pbpi";
                      }

                      if(val == "BANK TRANSFER BDO"){
                        pmode = "pbdo";
                      }
                      window.location.href = "thank-you.html?complete_name="+$("#complete_name").val()+"&order_id="+data.orderId+"&total_amount="+$('#cart-total').text()+"&paymode="+pmode;
                    }else{
                      alert("An error occurred while pocessing your order. Kindly recheck the phone number submitted and try again later.");
                      $('#btnSubmit').attr("disabled", false);
                      $('#btnSubmit').removeAttr("disabled");
                      $(this).find("button[type='submit']").prop('disabled',false);
                      $('#btnSubmit').text("SUBMIT");
                    }
                }
          });
        }
      }else{
        alert("Please enter your complete name.");
      }
    });




  $(window).load(function (){
    var element = document.getElementById('phone_number');
    var maskOptions = {
        mask: '+630000000000',
        lazy: false,  // make placeholder always visible
        placeholderChar: '#'     // defaults to '_'
    };
    var mask = new IMask(element, maskOptions);
    $(document).ajaxStart($.blockUI).ajaxStop($.unblockUI);
  });



