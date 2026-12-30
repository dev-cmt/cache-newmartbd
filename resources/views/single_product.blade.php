@extends('layouts.master')

@section('title')
    {{$data->name}}
@endsection

@section('tracking')
    @if(session()->has('api_add_to_cart'))
        <script>
            dataLayer.push({ecommerce: null});
            dataLayer.push({
                event: "add_to_cart",
                ecommerce: {
                    currency: "BDT",
                    value: {{ session('api_add_to_cart_data')['value'] ?? 0 }},
                    items: {!! session('api_add_to_cart_data')['products'] ?? '[]' !!}
                }
            });
            if (typeof fbq === 'function') {
                var addToCartItems = {!! session('api_add_to_cart_data')['products'] ?? '[]' !!};
                fbq('track', 'AddToCart', {
                    content_ids: addToCartItems.map(function (item) { return item.item_id; }),
                    content_name: addToCartItems.length ? addToCartItems[0].item_name : '',
                    content_type: 'product',
                    value: {{ session('api_add_to_cart_data')['value'] ?? 0 }},
                    currency: 'BDT'
                });
            }
        </script>
    @endif
    <script>
        var viewItemItems = {!! session('api_view_item_data')['products'] ?? '[]' !!};
        dataLayer.push({ecommerce: null});
        dataLayer.push({
            event: "view_item",
            ecommerce: {
                currency: "BDT",
                value: {{ session('api_view_item_data')['value'] ?? 0 }},
                items: {!! session('api_view_item_data')['products'] ?? '[]' !!}
            }
        });
        if (typeof fbq === 'function') {
            fbq('track', 'ViewContent', {
                content_ids: viewItemItems.map(function (item) { return item.item_id; }),
                content_name: viewItemItems.length ? viewItemItems[0].item_name : '',
                content_type: 'product',
                value: {{ session('api_view_item_data')['value'] ?? 0 }},
                currency: 'BDT'
            });
        }
    </script>
@endsection

@section('style')

    <style>
        .package-options {
            margin: 10px 0;
        }
        .package-options-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            color: #172033;
            font-size: 15px;
            font-weight: 700;
        }
        .package-options-heading:after {
            content: "";
            flex: 1;
            height: 2px;
            background: #e2e8f0;
        }
        .package-option {
            display: block;
            position: relative;
            margin-bottom: 18px;
            cursor: pointer;
        }
        .package-option:last-child {
            margin-bottom: 12px;
        }
        .package-option input {
            position: absolute;
            opacity: 0;
        }
        .package-option-card {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 4px 12px;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 2px 5px rgba(15, 23, 42, .08);
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        .package-option input:checked + .package-option-card {
            border-color: #24427f;
            box-shadow: 0 3px 9px rgba(36, 66, 127, .16);
        }
        .package-radio {
            flex: 0 0 22px;
            width: 22px;
            height: 22px;
            border: 2px solid #aeb8c7;
            border-radius: 50%;
        }
        .package-option input:checked + .package-option-card .package-radio {
            border: 6px solid #24427f;
        }
        .package-name {
            color: #172033;
            font-size: 19px;
            font-weight: 700;
        }
        .package-description {
            display: inline-block;
            margin-left: 8px;
            padding: 2px 5px;
            border-radius: 20px;
            background: #e8edf3;
            color: #405064;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .package-prices {
            margin-left: auto;
            text-align: right;
            white-space: nowrap;
        }
        .package-sale-price {
            color: #172033;
            font-size: 17px;
            font-weight: 700;
        }
        .package-regular-price {
            color: #8792a2;
            font-size: 14px;
            text-decoration: line-through;
        }
        .package-discount {
            position: absolute;
            top: -12px;
            right: 20px;
            max-width: 70%;
            padding: 2px 8px;
            border-radius: 18px;
            background: #e9224d;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            text-align: center;
            text-transform: uppercase;
        }
        @media (max-width: 575px) {
            .package-option-card {
                gap: 9px;
                padding: 7px 10px;
            }
            .package-name {
                font-size: 16px;
            }
            .package-description {
                margin-left: 0;
                margin-top: 4px;
                font-size: 10px;
            }
            .package-sale-price {
                font-size: 17px;
            }
            .package-discount {
                right: 12px;
                font-size: 11px;
            }
        }
        .combo-attr-input:checked + .variant-option-btn {
            border-color: #0088cc;
            background-color: #f0f9ff;
            color: #0088cc;
            font-weight: 600;
            box-shadow: 0 0 0 1.5px #0088cc;
        }
        .combo-options-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            color: #172033;
            font-size: 14px;
            font-weight: 700;
        }
        .combo-options-heading:after {
            content: "";
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }
        .combo-child-card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            padding: 10px 12px;
            margin-bottom: 10px;
        }
        .combo-child-thumb {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            background: #fff;
            flex-shrink: 0;
        }
        .combo-child-title {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
            line-height: 1.3;
        }
        .combo-child-meta {
            font-size: 11px;
            color: #64748b;
            margin-top: 2px;
        }
        .combo-child-price {
            font-weight: 700;
            color: #0088cc;
        }
        .combo-included-badge {
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }
        .combo-attr-fieldset {
            border: 0;
            margin: 8px 0 0;
            padding: 0;
            min-width: 0;
        }
        .combo-attr-legend {
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            width: auto;
            float: none;
        }
    </style>
@endsection

@section('body')
    <section>
        <div class="category_breadcrumb">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <p>
                            <a href="{{route('home')}}">Home</a>
                            /
                            <a href="javascript:void(0);">{{$data->name}}</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="products-details-section">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-4 col-12 mb-md-3 mb-2">
                        <div id="sing_prod_img_slider" class="carousel slide" data-ride="carousel">
                            @if($data->gallery_images)
                                <ol class="carousel-indicators">
                                    <li data-target="#sing_prod_img_slider" data-slide-to="0" class="active"></li>
                                    @if($data->gallery_images)
                                        @foreach($data->images as $key => $photo)
                                            <li data-target="#sing_prod_img_slider" data-slide-to="{{$key=$key+1}}"></li>
                                        @endforeach
                                    @endif
                                </ol>
                            @endif
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="{{$data->image_url ?? asset('frontEnd/images/no_image.png')}}" class="d-block w-100"
                                         alt="">
                                </div>
                                @if($data->gallery_images)
                                    @foreach($data->images as $photo)
                                        <div class="carousel-item">
                                            <img src="{{$photo ? asset($photo) : asset('frontEnd/images/no_image.png')}}" class="d-block w-100" alt="">
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            @if($data->gallery_images)
                                <button class="carousel-control-prev" type="button" data-target="#sing_prod_img_slider" data-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Previous</span>
                                </button>

                                <button class="carousel-control-next" type="button" data-target="#sing_prod_img_slider" data-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                </button>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-5 mb-3">
                        <h3 class="text-capitalize single_prod_title">{{$data->name}}</h3>
                        <h3 class="font-weight-bold single_prod_prices">
                            @if($data->sale_price > 0)
                                <span
                                    style="text-decoration: line-through; color: #555;opacity: .5">{{$web_settings->currency_sign}} {{$data->price}}</span>
                                <span style="color: #ed362c">{{$web_settings->currency_sign}} {{$data->sale_price}}</span>
                            @else
                                <span style="color: #ed362c">{{$web_settings->currency_sign}} {{$data->price}}</span>
                            @endif
                        </h3>
                        <p class="sku_text"><span>SKU: </span> <span class="p-0 pr-1">{{$data->sku}}</span></p>
                        <h4 class="single_prod_in_stock">স্টক : @if($data->total_stock > 0)<span class="text-success">ইন স্টক</span> @else <span
                                class="text-danger">স্টক আউট</span>@endif</h4>

                        <form action="{{route('add.cart',$data->id)}}" method="post">
                            @csrf
                            <input type="hidden" name="id" id="id" value="{{$data->id}}">
                            @if(($data->has_package ?? 0) == 1 && !empty($data->get_package))
                                <div class="package-options">
                                    <div class="package-options-heading">
                                        <span>🔥 LIMITED TIME OFFER</span>
                                    </div>
                                    @foreach($data->get_package as $packageItem)
                                        @php
                                            $packageItem = (object) $packageItem;
                                            $packageSalePrice = (float) ($packageItem->pkg_sale_price ?? 0);
                                            $packageRegularPrice = (float) ($packageItem->pkg_regular_price ?? 0);
                                            if ($packageSalePrice <= 0) {
                                                $packageSalePrice = $packageRegularPrice ?: (float) $data->price;
                                            }
                                        @endphp
                                        <label class="package-option">
                                            <input type="radio" name="package_id" value="{{ $packageItem->id }}"
                                                data-sale-price="{{ $packageSalePrice }}"
                                                data-regular-price="{{ $packageRegularPrice }}"
                                                {{ $loop->first ? 'checked' : '' }}>
                                            <span class="package-option-card">
                                                <span class="package-radio"></span>
                                                <span>
                                                    <span class="package-name">{{ $packageItem->package_name ?? 'Package' }}</span>
                                                    @if(!empty($packageItem->discount_text))
                                                        <span class="package-description">{{ $packageItem->discount_text }}</span>
                                                    @endif
                                                </span>
                                                <span class="package-prices">
                                                    <span class="package-sale-price">{{ $web_settings->currency_sign }} {{ number_format($packageSalePrice, 0) }}</span>
                                                    @if($packageRegularPrice > $packageSalePrice)
                                                        <br>
                                                        <span class="package-regular-price">{{ $web_settings->currency_sign }} {{ number_format($packageRegularPrice, 0) }}</span>
                                                    @endif
                                                </span>
                                            </span>
                                            @if($packageRegularPrice > $packageSalePrice)
                                                <span class="package-discount">
                                                    {{ number_format($packageRegularPrice - $packageSalePrice, 0) }} TAKA DISCOUNT
                                                </span>
                                            @endif
                                        </label>
                                    @endforeach
                                </div>
                            @endif

                            @if(($data->has_package ?? 0) == 1)
                                <input type="hidden" name="qty" id="qty" value="1">
                            @else
                                <div class="d-flex">
                                    <div class="qty-text-div">
                                        <span>পরিমান : </span>
                                    </div>
                                    <div class="qty_div">
                                        <div class="minus-qty-div">
                                            <i class="fa fa-minus" id="qty_minus"></i>
                                        </div>
                                        <div class="qty-div">
                                            <input type="text" name="qty" id="qty" min="1" value="{{$qty ?? 1}}" readonly>
                                        </div>
                                        <div class="plus-qty-div">
                                            <i class="fa fa-plus" id="qty_plus"></i>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- @if(!empty($data->is_combo) && !empty($data->combo_items))
                                @include('inc.combo-variant-options', ['data' => $data])
                            @endif --}}

                            @if($data->has_variant == 1)
                                <input type="hidden" name="choice_attributes" id="choice_attributes" class="choice_attributes">
                                <input type="hidden" name="variant_value" id="variant_value">
                                <div class="attributes mt-3">
                                    <div class="item">

                                        @foreach($data->attributes as $key => $att)
                                            @php $att = (object) $att; @endphp
                                            <div class="row mb-2">
                                                <div class="col-md-12 col-12">
                                                    <label class="mb-1"><b>{{$att->attribute_name}}</b></label><br>
                                                    <input type="hidden" name="attribute_id[]" value="{{$att->attribute_id}}">
                                                    @php $k = 0; @endphp
                                                    @foreach($att->values as $key2 => $attr_item)
                                                        @php $attr_item = (object) $attr_item; $attrName = $attr_item->name ?? ''; @endphp
                                                        <input type="radio" id="val_{{$key}}{{$key2}}" name="attribute_item_id[{{$att->attribute_id}}][]"
                                                               value="{{$attr_item->id ?? ''}}" data-attr-label="{{$attrName}}"
                                                               class="attr_checkbox" {{$k==0?'checked':""}}>
                                                        <label class="mb-0" for="val_{{$key}}{{$key2}}">
                                                            <span>{{$attrName}}</span>
                                                        </label>
                                                        @php $k++; @endphp
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="mt-md-4 mt-2">
                                <input type="submit" class="btn px-4 order_now_btn order_now_btn_m" name="order_now" value="অর্ডার করুন">
                            </div>

                            <div class="mt-2">
                                <input type="submit" class="btn px-4 add_cart_btn" name="add_cart" value="কার্ট-এ রাখুন">
                            </div>
                        </form>


                        <div class="mt-md-3 mt-2">
                            @if($web_settings->website_phone ?? null)
                                <h4 class="font-weight-bold">
                                    <a class="btn btn-success call-btn" href="tel:{{$web_settings->website_phone}}">
                                        <span>ফোনে অর্ডার করতে ক্লিক করুন</span><br>
                                        <i class="fa fa-phone text-warning"></i>
                                        {{$web_settings->website_phone}}
                                    </a>
                                </h4>
                            @endif

                            @if($web_settings->website_phone2 ?? null)
                                <h4 class="font-weight-bold">
                                    <a class="btn btn-success call-btn" href="tel:{{$web_settings->website_phone2}}">
                                        <span>ফোনে অর্ডার করতে ক্লিক করুন</span><br>
                                        <i class="fa fa-phone text-warning"></i>
                                        {{$web_settings->website_phone2}}
                                    </a>
                                </h4>
                            @endif

                            @if($web_settings->website_phone3 ?? null)
                                <h4 class="font-weight-bold">
                                    <a class="btn btn-success call-btn" href="tel:{{$web_settings->website_phone3}}">
                                        <span>ফোনে অর্ডার করতে ক্লিক করুন</span><br>
                                        <i class="fa fa-phone text-warning"></i>
                                        {{$web_settings->website_phone3}}
                                    </a>
                                </h4>
                            @endif
                        </div>

                        @if($shipping_methods->count() > 0)
                            <div class="col-12 mt-3 delivery_details" style="padding: 0">
                                <table class="table" style="color:#08c !important">
                                    <tbody>
                                    @foreach($shipping_methods as $item)
                                        <tr>
                                            <td style="padding-left: 0;border-bottom: 1px solid #ddd;">
                                                {{$item->text}}
                                            </td>
                                            <td style="border-bottom: 1px solid #ddd;">
                                                <b>{{$web_settings->currency_sign}} {{$item->amount}}</b>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                        @if($web_settings->bkash_merchant_numb ?? null)
                            <h6 class="font-weight-bold text-danger mt-md-3 mt-2">বিকাশ নাম্বার : {{$web_settings->bkash_merchant_numb}}</h6>
                        @endif
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <ul class="nav nav-tabs nav-tabs-mod">
                            <li class="nav-item">
                                <a class="nav-link active" href="#">পন্যের বিবরণ</a>
                            </li>
                        </ul>
                        <div class="tab-content tab-content-mod">
                            <div class="tab-pane active">
                                <div class="product-description-content">
                                    <div class="text-muted">পন্যের বিবরণ লোড হচ্ছে...</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-5 related-products">
                    <div class="col-md-12">
                        <h4 class="mb-3">রিলেটেড প্রোডাক্ট</h4>
                    </div>
                </div>

                <div class="row m-0">
                    @foreach($related_prod as $item)
                        <div class="col-md-2 col-6 main-product">
                            <div class="main-product-inner-wrapper text-center">
                                <a href="{{route('product.details',[$item->slug,$item->id])}}">
                                    <img {!! img_attrs($item->image_url ?? null, [
                                        'widths' => [240, 360, 480, 720],
                                        'default' => 480,
                                        'sizes' => '(max-width: 767px) 50vw, 16.66vw',
                                        'width' => 400,
                                        'height' => 400,
                                    ]) !!} alt="{{$item->name}}">
                                </a>
                                @if($item->sale_price != 0)
                                    <p class="mb-0" style="text-decoration: line-through;color: #b8b8b8">{{$web_settings->currency_sign}} {{$item->price}}</p>
                                    <p class="font-weight-bold mb-0" style="color: #fca204">{{$web_settings->currency_sign}} {{$item->sale_price}}</p>
                                @else
                                    <p class="font-weight-bold mb-0" style="margin-top: 24px;color: #fca204">{{$web_settings->currency_sign}} {{$item->price}}</p>
                                @endif
                                <p class="mb-0 prod_name"><a href="{{route('product.details',[$item->slug,$item->id])}}">{{$item->name}}</a></p>
                                <form action="{{route('add.cart',$item->id)}}" method="post">
                                    @csrf
                                    <input type="hidden" name="qty" value="1">
                                    <input type="submit" class="btn btn-sm w-100 mb-2 order_now_btn" name="order_now" value="অর্ডার করুন">
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>


            </div>
        </div>
    </section>
@endsection

@section('script')
    <script>
        var productVariants = {!! json_encode($data->get_product_attributes ?? $data->get_attributes ?? []) !!};
        var baseProductSku = @json($data->sku ?? '');
        var productDescriptionUrl = @json(rtrim(env('IMS_APP_BASE_URL'), '/') . '/api/v1/app/product-description/' . $data->id);

        function loadProductDescription() {
            var descriptionContent = $('.product-description-content');

            fetch(productDescriptionUrl, {
                headers: {
                    Accept: 'application/json'
                }
            })
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error('Product description request failed with status ' + response.status);
                    }
                    return response.json();
                })
                .then(function (data) {
                    var description = data && data.success && data.description
                        ? data.description.description
                        : null;

                    if (typeof description !== 'string') {
                        throw new Error('Product description was not included in the API response');
                    }

                    descriptionContent.html(description);
                })
                .catch(function (error) {
                    console.error('Unable to load product description:', error);
                    descriptionContent.html(
                        '<div class="alert alert-danger mb-0">পন্যের বিবরণ লোড করা যায়নি। অনুগ্রহ করে আবার চেষ্টা করুন।</div>'
                    );
                });
        }

        $('#qty_plus').on('click', function () {
            var qty = $('#qty').val();
            qty++;
            $('#qty').val(qty);
        });

        $('#qty_minus').on('click', function () {
            var qty = $('#qty').val();
            qty--;
            if (qty < 1) {
                $('#qty').val(1);
            } else {
                $('#qty').val(qty);
            }

        });

        $(document).ready(function () {
            loadProductDescription();

            var $packageOptions = $('.package-option input[name="package_id"]');
            if ($packageOptions.length) {
                var packageCurrency = @json($web_settings->currency_sign ?? '৳');
                $packageOptions.on('change', function () {
                    var salePrice = parseFloat($(this).data('sale-price')) || 0;
                    var regularPrice = parseFloat($(this).data('regular-price')) || 0;
                    var formattedSalePrice = salePrice.toLocaleString('en-US', {maximumFractionDigits: 2});

                    $('.sale_price').text(packageCurrency + ' ' + formattedSalePrice);
                    if (regularPrice > salePrice) {
                        var formattedRegularPrice = regularPrice.toLocaleString('en-US', {maximumFractionDigits: 2});
                        if (!$('.regular_price').length) {
                            $('<span class="regular_price" style="text-decoration: line-through; color: #555; opacity: .5"></span>')
                                .prependTo('.single_prod_prices');
                        }
                        $('.regular_price').text(packageCurrency + ' ' + formattedRegularPrice);
                        if (!$('.save_taka').length) {
                            $('<span class="save_taka badge badge-warning p-1" style="font-size: 11px"></span>')
                                .appendTo('.single_prod_prices');
                        }
                        $('.save_taka').text('Save ' + (regularPrice - salePrice).toLocaleString('en-US', {maximumFractionDigits: 2}) + 'TK');
                    } else {
                        $('.regular_price, .save_taka').remove();
                    }
                });
                $packageOptions.filter(':checked').trigger('change');
            }

            var choice_attributes2 = [];
            var variant_value = [];
            $(".attr_checkbox:checked").each(function () {
                choice_attributes2.push($(this).data('attr-label') || $(this).val());
                variant_value.push($(this).val());
            });
            $('#choice_attributes').val(choice_attributes2);
            $('#variant_value').val(variant_value.join(','));
            get_variant();

            syncAllComboChildren();
        });

        function syncComboChild($card) {
            var selectedIds = [];
            var selectedLabels = [];
            var swatchImg = '';

            $card.find('.combo-attr-fieldset').each(function () {
                var $checked = $(this).find('.combo-attr-input:checked');
                var label = $checked.length ? String($checked.data('attr-label') || '') : '';
                $(this).find('.combo-selected-value').text(label);
                if ($checked.length) {
                    selectedIds.push(String($checked.val()));
                    var attrName = String($checked.data('combo-attr-name') || '');
                    selectedLabels.push(attrName ? (attrName + ': ' + label) : label);
                    if (!swatchImg && $checked.data('image')) {
                        swatchImg = String($checked.data('image'));
                    }
                }
            });

            var variants = $card.data('variants') || [];
            if (typeof variants === 'string') {
                try { variants = JSON.parse(variants); } catch (e) { variants = []; }
            }

            var matched = null;
            if (selectedIds.length && Array.isArray(variants) && variants.length) {
                matched = variants.find(function (v) {
                    var itemIds = [];
                    if (typeof v.attribute_item_ids === 'string') {
                        try { itemIds = JSON.parse(v.attribute_item_ids); } catch (e) { itemIds = []; }
                    } else if (Array.isArray(v.attribute_item_ids)) {
                        itemIds = v.attribute_item_ids;
                    }
                    itemIds = itemIds.map(function (id) { return String(id); });
                    if (itemIds.length !== selectedIds.length) return false;
                    return selectedIds.every(function (id) { return itemIds.includes(id); });
                }) || null;
            }

            $card.find('.combo-variant-id').val(matched ? (matched.id || '') : '');
            $card.find('.combo-variant-sku').val(matched ? (matched.variant_sku || matched.sku || '') : ($card.find('.combo-child-sku').text() || ''));
            $card.find('.combo-variant-text').val(selectedLabels.join(', '));
            if (matched && (matched.variant_sku || matched.sku)) {
                $card.find('.combo-child-sku').text(matched.variant_sku || matched.sku);
            }

            var imgToUse = (matched && (matched.variant_image || matched.image)) || swatchImg;
            if (imgToUse) {
                $card.find('.combo-child-thumb').removeAttr('srcset sizes').attr('src', imgToUse);
            }
        }

        function syncAllComboChildren() {
            $('[data-combo-child]').each(function () {
                syncComboChild($(this));
            });
        }

        $(document).on('change', '.combo-attr-input', function () {
            syncComboChild($(this).closest('[data-combo-child]'));
        });

        //variant
        function get_variant() {
            $('.loader-wrapper').addClass('active');
            $('.loader').addClass('active');

            var choice_attributes = [];
            $(".attr_checkbox:checked").each(function () {
                choice_attributes.push($(this).data('attr-label') || $(this).val());
            });
            var product_id = $('#id').val();
            var quantity = $('#qty').val();

            var CSRF = `{{csrf_token()}}`;
            $.ajax({
                type: "POST",
                url: `{{route('ajax.get.variant')}}`,
                data: {_token: CSRF, choice_attributes: choice_attributes, id: product_id, quantity: quantity},
                success: function (data) {
                    //$('.sku-value').text(data.sku);
                    $('.price-value').text(data.price);
                    $('.sub-total-value').text(data.subtotal);
                    $('#choice_attributes').val(data.choice_attributes);
                    $('.loader-wrapper').removeClass('active');
                    $('.loader').removeClass('active');
                }
            });
        }

        $(document).on('click', '.attr_checkbox', function () {
            //alert(3)
            $(this).parent().parent().find('.attribute-name-value').text($(this).val());
            var variant_value = [];
            $('.attr_checkbox:checked').each(function () {
                variant_value.push($(this).val());
            });
            $('#variant_value').val(variant_value.join(','));
            get_variant();
        });
    </script>
@endsection
