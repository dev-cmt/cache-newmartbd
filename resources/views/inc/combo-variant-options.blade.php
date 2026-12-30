@php
    $comboItems = $data->combo_items ?? [];
@endphp

@if (!empty($comboItems))
    <div class="combo-options mt-3 mb-3">
        <div class="combo-options-heading">
            <span>কম্বো প্রোডাক্টসমূহ ({{ count($comboItems) }})</span>
        </div>

        @foreach ($comboItems as $comboIndex => $comboChild)
            @php
                $comboChild = (object) $comboChild;
                $comboChildId = $comboChild->product_id ?? $comboChild->id ?? $comboIndex;
                $comboAttrs = $comboChild->attributes ?? [];
                $comboVariants = collect($comboChild->get_product_attributes ?? [])->values()->all();
                $firstComboVariant = $comboVariants[0] ?? null;
                $defaultVariantIds = is_object($firstComboVariant)
                    ? ($firstComboVariant->attribute_item_ids ?? [])
                    : (is_array($firstComboVariant) ? ($firstComboVariant['attribute_item_ids'] ?? []) : []);
                if (is_string($defaultVariantIds)) {
                    $defaultVariantIds = json_decode($defaultVariantIds, true) ?: [];
                }
                $defaultVariantIds = array_values(array_map('strval', (array) $defaultVariantIds));
                $comboImg = $comboChild->thumbnail ?? $comboChild->image ?? null;
                $comboPrice = (float) ($comboChild->discount_price ?? $comboChild->sale_price ?? $comboChild->regular_price ?? 0);
            @endphp
            <section class="combo-child-card" data-combo-child="{{ $comboChildId }}" data-variants='@json($comboVariants)'>
                <input type="hidden" name="combo_items[{{ $comboChildId }}][product_id]" value="{{ $comboChildId }}">
                <input type="hidden" name="combo_items[{{ $comboChildId }}][variant_id]" class="combo-variant-id" value="">
                <input type="hidden" name="combo_items[{{ $comboChildId }}][variant_sku]" class="combo-variant-sku" value="{{ $comboChild->sku ?? '' }}">
                <input type="hidden" name="combo_items[{{ $comboChildId }}][variant_text]" class="combo-variant-text" value="">

                <div class="combo-child-header d-flex align-items-center">
                    <img {!! img_attrs($comboImg, ['widths' => [120, 240], 'default' => 120, 'sizes' => '48px', 'width' => 48, 'height' => 48]) !!}
                         class="combo-child-thumb mr-2" alt="{{ $comboChild->name ?? 'Combo item' }}">
                    <div class="flex-grow-1 min-w-0">
                        <div class="combo-child-title">{{ $comboChild->name ?? '' }}</div>
                        <div class="combo-child-meta d-flex flex-wrap align-items-center">
                            @if (!empty($comboChild->sku))
                                <span class="mr-2">SKU: <span class="combo-child-sku">{{ $comboChild->sku }}</span></span>
                            @endif
                            @if ($comboPrice > 0)
                                <span class="combo-child-price">{{ $web_settings->currency_sign ?? '৳' }} {{ number_format($comboPrice, 0) }}</span>
                            @endif
                        </div>
                    </div>
                    @if (empty($comboAttrs))
                        <span class="badge badge-success combo-included-badge">অন্তর্ভুক্ত</span>
                    @endif
                </div>

                @if (!empty($comboAttrs))
                    <div class="combo-child-attrs mt-2">
                        @foreach ($comboAttrs as $groupIndex => $group)
                            @php
                                $group = (object) $group;
                                $attrId = $group->attribute_id ?? $groupIndex;
                                $attrName = $group->attribute_name ?? '';
                                $values = $group->values ?? [];
                            @endphp
                            <fieldset class="combo-attr-fieldset" data-combo-attribute-group="{{ $attrId }}">
                                <legend class="combo-attr-legend mb-1">
                                    <span>{{ $attrName }}</span>:
                                    <span class="combo-selected-value text-primary font-weight-bold" style="color: #0088cc !important;"></span>
                                </legend>
                                <div class="variant-options-group d-flex flex-wrap align-items-center" style="gap: 8px;">
                                    @foreach ($values as $valueIndex => $value)
                                        @php
                                            $value = (object) $value;
                                            $valId = $value->id ?? $valueIndex;
                                            $valName = $value->name ?? '';
                                            $valImg = $value->image ?? $value->variant_image ?? '';
                                            $inputId = "combo_{$comboChildId}_{$attrId}_{$valId}";
                                            $defaultValueId = $defaultVariantIds[$groupIndex] ?? null;
                                        @endphp
                                        <div class="custom-variant-item">
                                            <input type="radio"
                                                   id="{{ $inputId }}"
                                                   class="combo-attr-input d-none"
                                                   name="combo_variant[{{ $comboChildId }}][{{ $attrId }}]"
                                                   value="{{ $valId }}"
                                                   data-combo-attr="{{ $attrId }}"
                                                   data-combo-attr-name="{{ $attrName }}"
                                                   data-combo-child-id="{{ $comboChildId }}"
                                                   data-attr-label="{{ $valName }}"
                                                   data-image="{{ $valImg }}"
                                                   {{ ($defaultValueId !== null && (string) $valId === (string) $defaultValueId) || ($defaultValueId === null && $loop->first) ? 'checked' : '' }}
                                                   required>
                                            <label class="variant-option-btn mb-0 d-inline-flex align-items-center justify-content-center cursor-pointer"
                                                   for="{{ $inputId }}">
                                                @if (!empty($valImg))
                                                    <img {!! img_attrs($valImg, ['widths' => [120, 240], 'default' => 120, 'sizes' => '32px', 'width' => 24, 'height' => 24]) !!}
                                                         class="variant-swatch-img mr-1" alt="{{ $valName }}">
                                                @endif
                                                <span class="variant-text">{{ $valName }}</span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endforeach
                    </div>
                @endif
            </section>
        @endforeach
    </div>
@endif
