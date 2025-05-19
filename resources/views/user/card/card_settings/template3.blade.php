<div class="card_template sleek_card_preview">
    <div class="card_preview bg-white">
        <div class="position-relative">
            <div class="cover_photo sleek_cover_photo"
                @if (!$card->cover_image) style="height: 315px; background: {{ $card->card_color }}" @endif>
                @if ($card->cover_image)
                    <img src="{{ asset($card->cover_image) }}" class="cover_img_src img-fluid w-100" style="max-height: 350px;" alt="Cover">
                @endif
                {{-- <img src="{{ asset('assets/images/about.jpg') }}" class="cover_img_src img-fluid w-100" alt="Cover"> --}}
            </div>
        </div>
        <div class="profile_info sleek_profile_info shadow-sm">
            <div class="logo sleek_card_logo mb-3 position-relative">
                @if ($card->profile_image)
                    <img src="{{ asset($card->profile_image) }}" class="img-fluid profile_img_src" alt="User name">
                @else
                    <img src="{{ asset('assets/images/user.jpg') }}" class="img-fluid" alt="User name">
                @endif
                {{-- <img src="{{ asset('assets/images/user.jpg') }}" class="profile_img_src img-fluid" alt="User name"> --}}
            </div>
            <div class="card_info p-0 border-0">
                <h2 class="preview__name" id="preview_name">
                    {{ isset($card->prefix) ? $card->prefix : '' }}
                    {{ isset($card->first_name) ? $card->first_name : '' }}
                    {{ isset($card->middle_name) ? $card->middle_name : '' }}
                    {{ isset($card->last_name) ? $card->last_name : '' }}
                    {{ isset($card->suffix) ? $card->suffix : '' }}

                    @if (isset($card->maiden_name))
                        ({{ $card->maiden_name }})
                    @endif

                    @if (isset($card->accreditations))
                        <small>{{ isset($card->accreditations) ? $card->accreditations : '' }}</small>
                    @endif
                </h2>
                <h5 class="preview__title" id="preview_title">{{ isset($card->job_title) ? $card->job_title : '' }}
                </h5>
                <h4 class="preview__department" id="preview_department">
                    {{ isset($card->department) ? $card->department : '' }}</h4>
                <h6 class="preview__company" id="preview_company">
                    <em>{{ isset($card->company) ? $card->company : '' }}</em>
                </h6>
                <h6 class="preview__location" id="preview_location">
                    <em>{{ isset($card->location) ? $card->location : '' }}</em>
                </h6>
            </div>
        </div>
        <div class="p-3" style="padding-top: 0px !important;">
            <div class="mb-2">
                <div class="headline mb-4 preview__headline" id="preview_headline">
                    {{ isset($card->headline) ? $card->headline : '' }}
                </div>
                @if (isset($card->pronouns) || isset($card->preferred_name))
                    <div class="goes_by_info">
                        <div>
                            <div class="preview__goes__by d-inline">
                                <svg class="svg_cls" viewBox="0 0 14 14" height="0.875rem" weight="0.875rem"
                                    fill="rgb(154, 154, 154)" stroke="#E2E8F0">
                                    <path
                                        d="M0 3C0 1.89543 0.895431 1 2 1H12C13.1046 1 14 1.89543 14 3V8.625C14 9.72957 13.1046 10.625 12 10.625H5.41128C5.14607 10.625 4.89171 10.7304 4.70418 10.9179L2.26213 13.3599C2.07314 13.5489 1.75 13.4151 1.75 13.1478V11.2083C1.75 10.8862 1.48883 10.625 1.16667 10.625C0.522335 10.625 0 10.1027 0 9.45833V3ZM6.125 4.5H4.375V6.25H5.25V7.125C5.37305 7.125 5.48698 7.10221 5.5918 7.05664C5.69661 7.01107 5.78776 6.94954 5.86523 6.87207C5.94271 6.7946 6.00651 6.70117 6.05664 6.5918C6.10677 6.48242 6.12956 6.36849 6.125 6.25V4.5ZM9.625 4.5H7.875V6.25H8.75V7.125C8.87305 7.125 8.98698 7.10221 9.0918 7.05664C9.19661 7.01107 9.28776 6.94954 9.36523 6.87207C9.44271 6.7946 9.50651 6.70117 9.55664 6.5918C9.60677 6.48242 9.62956 6.36849 9.625 6.25V4.5Z">
                                    </path>
                                </svg>
                                <span class="goes_by">Goes by</span>
                            </div>
                            <span class="preferred_name preview__preferred__name"
                                id="preview_preferred_name">{{ isset($card->preferred_name) ? $card->preferred_name : '' }}</span>
                            <span class="pronouns_name preview__pronouns__name" id="preview_pronouns_name">
                                <em>
                                    @if (isset($card->pronouns))
                                        ({{ $card->pronouns }})
                                    @endif
                                </em>
                            </span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <div class="social_links bg-white">
            <ul class="m-0 pl-0">
                @foreach ($card->vcardSocials as $fieldCounter => $field)
                    @php
                        $id = $field->social_field_id;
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
                        } elseif ($item->type == 'number') {
                            $link = $item->base_link . '/' . preg_replace('/[^0-9]/', '', $field->url);
                        }
                        // dump($link, $item->type);
                    @endphp
                    <li id="social_link_{{ $fieldCounter }}" data-fieldcounter={{ $fieldCounter }}
                        data-id={{ $field->social_field_id }}>
                        <a href="{{ $link }}"
                            @if ($item->type == 'note' || $item->type == 'date') onclick="copyToClipboard('{{ addslashes($field['url']) }}'); return false;" @endif
                            @if (in_array($item->type, ['link', 'email', 'number', 'username'])) target="_blank" @endif class="d-flex align-items-center">
                            <div>
                                <i class="{{ $item->icon }}"
                                    style="background: {{ $card->card_color }} !important;"></i>
                            </div>
                            <div>
                                @if ($item->type == 'phone')
                                    <span
                                        class='label_data_{{ $fieldCounter }}'>{{ $field->country_code }}{{ $field->url }}</span>
                                @elseif($item->type == 'username' || $item->type == 'pdf')
                                    <span class='label_data_{{ $fieldCounter }}'>{{ $field->display_text }}</span>
                                @elseif($item->type == 'link')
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
                {{-- <li id="social_link_1">
                    <a href="#" class="d-flex align-items-center">
                        <div>
                            <i class="fas fa-globe"></i>
                        </div>
                        <div>
                            <span class="label_data_1">fds</span>
                        </div>
                    </a>
                </li>
                <li id="social_link_2">
                    <a href="#" class="d-flex align-items-center">
                        <div>
                            <i class="fab fa-linkedin"></i>
                        </div>
                        <div>
                            <span class="label_data_2">lin#</span>
                        </div>
                    </a>
                </li>
                <li id="social_link_3">
                    <a href="#" class="d-flex align-items-center">
                        <div>
                            <i class="fas fa-link"></i>
                        </div>
                        <div>
                            <span class="label_data_3">fds</span>
                        </div>
                    </a>
                </li> --}}
            </ul>
        </div>
    </div>
</div>
