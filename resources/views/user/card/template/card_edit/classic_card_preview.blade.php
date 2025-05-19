<div class="card_template classic_card_preview">
    <div class="card_preview">
        <div class="position-relative">
            <div class="cover_photo"
                @if (!$card->cover_image && !$coverImage) style="height: 300px; background: {{ $card->card_color }}" @endif>
                @if ($card->cover_image || $coverImage)
                    <img src="{{ $coverImage ? asset($coverImage) : asset($card->cover_image) }}"
                        class="cover_img_src img-fluid w-100" style="max-height:350px" alt="Cover">
                @endif
                {{-- <img src="{{ $card->cover_image ? asset($card->cover_image) : asset('assets/images/about.jpg') }}" class="img-fluid w-100" alt="Cover"> --}}
                <div class="shape">
                    <div class="position-relative">
                        <svg preserveAspectRatio="xMinYMax meet" viewBox="0 0 246 57" xmlns="http://www.w3.org/2000/svg"
                            class="css-ruqu9c">
                            <path clip-rule="evenodd"
                                d="M 214.7168,6.1113281 C 195.65271,5.9023124 172.37742,11.948182 137.87305,32.529297 110.16613,49.05604 86.980345,56.862784 65.015625,57 H 65 v 1 H 246 V 11.453125 C 236.0775,8.6129313 226.15525,6.2367376 214.7168,6.1113281 Z"
                                fill="white" fill-rule="evenodd"></path>
                            <path clip-rule="evenodd"
                                d="M 0,35.773438 V 58 H 65 L 64.97852,57 C 43.192081,57.127508 22.605139,49.707997 0,35.773438 Z "
                                fill="white" fill-rule="evenodd"></path>
                            <path clip-rule="evenodd"
                                d="m 0,16.7221 v 19.052 C 45.4067,63.7643 82.6667,65.4583 137.873,32.5286 193.08,-0.401184 219.54,3.87965 246,11.4535 V 6.51403 C 185.24,-16.8661 135.913,29.331 97.6933,40.8564 59.4733,52.3818 33.6467,44.1494 0,16.7221 Z "
                                fill="#7239d6" fill-rule="evenodd"></path>
                        </svg>
                        <div class="logo">
                            @if ($card->profile_image || $profileImage)
                                <img src="{{ $card->profile_image ? asset($card->profile_image) : asset($profileImage) }}"
                                    class="profile_img_src img-fluid" alt="User name">
                            @else
                                <img src="{{ asset('assets/images/user.jpg') }}" class="img-fluid" alt="User name">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- @dd($cardInfo['title']) --}}
        <div class="p-3 bg-white">
            <div class="card_info mb-4">
                <h2 class="preview__name" id="preview_name">
                    {{ isset($cardInfo['prefix']) ? $cardInfo['prefix'] : $card->prefix ?? '' }}
                    {{ isset($cardInfo['first_name']) ? $cardInfo['first_name'] : $card->first_name ?? '' }}
                    {{ isset($cardInfo['middle_name']) ? $cardInfo['middle_name'] : $card->middle_name ?? '' }}
                    {{ isset($cardInfo['last_name']) ? $cardInfo['last_name'] : $card->last_name ?? '' }}
                    {{ isset($cardInfo['suffix']) ? $cardInfo['suffix'] : $card->suffix ?? '' }}

                    @if (isset($cardInfo['maiden_name']) && $cardInfo['maiden_name'])
                        ({{ $cardInfo['maiden_name'] }})
                    @elseif(isset($card->maiden_name) && $card->maiden_name)
                        ({{ $card->maiden_name }})
                    @endif

                    <small>{{ isset($cardInfo['accreditations']) ? $cardInfo['accreditations'] : $card->accreditations ?? '' }}</small>
                </h2>
                <h5 class="preview__title" id="preview_title">
                    {{ isset($cardInfo['title']) ? $cardInfo['title'] : $card->job_title }}</h5>
                <h4 class="preview__department" id="preview_department">
                    {{ isset($cardInfo['department']) ? $cardInfo['department'] : $card->department }}</h4>
                <h6 class="preview__company" id="preview_company">
                    <em>{{ isset($cardInfo['company']) ? $cardInfo['company'] : $card->company }}</em></h6>
                <h6 class="preview__location" id="preview_location">
                    <em>{{ isset($cardInfo['location']) ? $cardInfo['location'] : $card->location }}</em></h6>
            </div>
            <div class="mb-2">
                <div class="headline mb-4 preview__headline" id="preview_headline">
                    {{ isset($cardInfo['headline']) ? $cardInfo['headline'] : $card->headline }}
                </div>
                @if ((isset($cardInfo['pronouns']) && $cardInfo['pronouns']) || $card->pronouns)
                    <div class="goes_by_info">
                        <div>
                            <div id="preview_goes_by" class="preview__goes__by d-inline">
                                <svg class="svg_cls" viewBox="0 0 14 14" height="0.875rem" weight="0.875rem"
                                    fill="rgb(154, 154, 154)" stroke="#E2E8F0">
                                    <path
                                        d="M0 3C0 1.89543 0.895431 1 2 1H12C13.1046 1 14 1.89543 14 3V8.625C14 9.72957 13.1046 10.625 12 10.625H5.41128C5.14607 10.625 4.89171 10.7304 4.70418 10.9179L2.26213 13.3599C2.07314 13.5489 1.75 13.4151 1.75 13.1478V11.2083C1.75 10.8862 1.48883 10.625 1.16667 10.625C0.522335 10.625 0 10.1027 0 9.45833V3ZM6.125 4.5H4.375V6.25H5.25V7.125C5.37305 7.125 5.48698 7.10221 5.5918 7.05664C5.69661 7.01107 5.78776 6.94954 5.86523 6.87207C5.94271 6.7946 6.00651 6.70117 6.05664 6.5918C6.10677 6.48242 6.12956 6.36849 6.125 6.25V4.5ZM9.625 4.5H7.875V6.25H8.75V7.125C8.87305 7.125 8.98698 7.10221 9.0918 7.05664C9.19661 7.01107 9.28776 6.94954 9.36523 6.87207C9.44271 6.7946 9.50651 6.70117 9.55664 6.5918C9.60677 6.48242 9.62956 6.36849 9.625 6.25V4.5Z">
                                    </path>
                                </svg>
                                <span class="goes_by">Goes by</span>
                            </div>
                            <span class="preferred_name preview__preferred__name"
                                id="preview_preferred_name">{{ isset($cardInfo['preferred_name']) ? $cardInfo['preferred_name'] : $card->preferred_name }}</span>
                            <span class="pronouns_name preview__pronouns__name" id="preview_pronouns_name">
                                <em>
                                    @if ((isset($cardInfo['pronouns']) && $cardInfo['pronouns']) || $card->pronouns)
                                        ({{ isset($cardInfo['pronouns']) ? $cardInfo['pronouns'] : $card->pronouns }})
                                    @endif
                                </em>
                            </span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <div class="social_links bg-white">

            @php

                $fieldsData = session('fields', []);

            @endphp


            <ul class="m-0 pl-0">
                @foreach ($card->vcardSocials as $fieldCounter => $field)
                    {{-- @dd($fields) --}}
                    @php
                        $id = $field->social_field_id;
                        // dump($id);
                        $item = DB::table('fields_inputs')->where('id', $id)->first();
                        $link = '';
                        if ($item->type == 'link' || $item->type == 'username') {
                            $link = $field->url;
                        } elseif ($item->type == 'pdf') {
                            $link = asset($field->url);
                        } elseif ($item->type == 'phone') {
                            $link = 'tel:' . $field->country_code . $field->url;
                        } elseif ($item->type == 'email') {
                            $link = 'mailto:' . $field->url;
                        }
                        // dump($link, $item->type);
                    @endphp
                    <li id="social_link_{{ $fieldCounter }}" data-fieldcounter={{ $fieldCounter }}
                        data-id={{ $field->social_field_id }}>
                        <a href="{{ $link }}"
                            @if ($item->type == 'note' || $item->type == 'date') onclick="copyToClipboard('{{ addslashes($field['url']) }}'); return false;" @endif
                            @if (in_array($item->type, ['link', 'email', 'number', 'username'])) target="_blank" @endif class="d-flex align-items-center">
                            <div>
                                <i class="{{ $item->icon }}"></i>
                            </div>
                            <div>
                                @if ($item->type == 'phone')
                                    <span
                                        class='label_data_{{ $fieldCounter }}'>{{ $field->country_code }}{{ $field->url }}</span>
                                @elseif($item->type == 'username' || $item->type == 'pdf')
                                    <span class='label_data_{{ $fieldCounter }}'>{{ $field->display_text }}</span>
                                @elseif($item->type == 'link')
                                    <span class='label_data_{{ $fieldCounter }}'>{{ $field->display_text }}</span>
                                @else
                                    <span class='label_data_{{ $fieldCounter }}'>{{ $field->url }}</span>
                                @endif
                                @if ($item->label_type == 'dropdown' && $field->display_text)
                                    @if ($item->type == 'phone')
                                        <p class='lable_dropdown_{{ $fieldCounter }} m-0'
                                            style='font-size: 15px; font-weight:300'>
                                            {{ ucfirst($field->display_text) }}</p>
                                    @else
                                        <p class='lable_dropdown_{{ $fieldCounter }} m-0'
                                            style='font-size: 15px; font-weight:300'>{{ $field->display_text }}</p>
                                    @endif
                                @endif
                            </div>
                        </a>
                    </li>
                @endforeach
                {{-- @foreach ($fields as $fieldCounter => $field)
                @php
                    $id = $field['id'];
                    $item = DB::table('fields_inputs')->where('id', $id)->first();
                @endphp
                    <li id="social_link_{{$fieldCounter}}" data-fieldcounter={{$fieldCounter}} data-id={{$field['id']}}>
                        <a href="#" class="d-flex align-items-center">
                            <div>
                                <i class="{{$item->icon}}"></i>
                            </div>
                            <div>
                                @if ($item->type == 'phone')
                                <span class='label_data_{{$fieldCounter}}'>{{ $field['countryCode'] }}{{$field['url']}}</span>
                                @elseif($item->type == 'username' || $item->type == 'pdf')
                                <span class='label_data_{{$fieldCounter}}'>{{ $field['display_text'] }}</span>
                                @else
                                <span class='label_data_{{$fieldCounter}}'>{{$field['url']}}</span>
                                @endif
                                @if ($item->label_type == 'dropdown' && $field['display_text'])
                                <p class='lable_dropdown_{{$fieldCounter}} m-0' style='font-size: 15px; font-weight:300'>{{$field['display_text']}}</p>
                                @endif
                            </div>
                        </a>
                    </li>
                @endforeach --}}
            </ul>
        </div>
    </div>
</div>
