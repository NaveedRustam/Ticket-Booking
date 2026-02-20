@extends('layouts.app')
@extends('layouts.user')

@section('content')
    <style>
        .tt {
            margin: auto
        }
    </style>
    <div class="container">
        <div class="row">
            <div class="col-md-9 tt">
                <table class="table mt-3 ">
                    <thead style="font-size: 20px ; height:50px ;     font-family: EncodeSansExpanded-Regular, arial, tahoma;
                    border-bottom: 2px solid #dbdeed !important;">
                        <tr>
                            <td> Stadium Name</td>
                            <td class="text-end">City</td>
                            <td class="text-end">Location</td>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Cairo Stadium Sports Hall</td>
                            <td class="text-end">Cairo</td>
                            <td class="text-end" style=""> <a href="https://maps.app.goo.gl/caHEdi2s9kjPfiVJ8"
                                    target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-pin-map" viewBox="0 0 16 16" style="width: 25px; height: 25px; margin-right:15px; cursor: pointer;">
                                        <path fill-rule="evenodd"
                                            d="M3.1 11.2a.5.5 0 0 1 .4-.2H6a.5.5 0 0 1 0 1H3.75L1.5 15h13l-2.25-3H10a.5.5 0 0 1 0-1h2.5a.5.5 0 0 1 .4.2l3 4a.5.5 0 0 1-.4.8H.5a.5.5 0 0 1-.4-.8z" />
                                        <path fill-rule="evenodd"
                                            d="M8 1a3 3 0 1 0 0 6 3 3 0 0 0 0-6M4 4a4 4 0 1 1 4.5 3.969V13.5a.5.5 0 0 1-1 0V7.97A4 4 0 0 1 4 3.999z" />
                                    </svg>


                                </a></td>


                        </tr>
                                         <tr>
                            <td>Al Salam Stadium Sport Hall</td>
                            <td class="text-end">Al Salam </td>
                            <td class="text-end" style=""> <a href="https://maps.app.goo.gl/F8hvBLGMxvrzmJCL7"
                                    target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-pin-map" viewBox="0 0 16 16" style="width: 25px; height: 25px; margin-right:15px; cursor: pointer;">
                                        <path fill-rule="evenodd"
                                            d="M3.1 11.2a.5.5 0 0 1 .4-.2H6a.5.5 0 0 1 0 1H3.75L1.5 15h13l-2.25-3H10a.5.5 0 0 1 0-1h2.5a.5.5 0 0 1 .4.2l3 4a.5.5 0 0 1-.4.8H.5a.5.5 0 0 1-.4-.8z" />
                                        <path fill-rule="evenodd"
                                            d="M8 1a3 3 0 1 0 0 6 3 3 0 0 0 0-6M4 4a4 4 0 1 1 4.5 3.969V13.5a.5.5 0 0 1-1 0V7.97A4 4 0 0 1 4 3.999z" />
                                    </svg>


                                </a></td>


                        </tr>
                                         <tr>
                            <td>New Suez Stadium Sport Hall</td>
                            <td class="text-end">Suez</td>
                            <td class="text-end" style=""> <a href="https://maps.app.goo.gl/mq95BpWvrQnQiVsq5"
                                    target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-pin-map" viewBox="0 0 16 16" style="width: 25px; height: 25px; margin-right:15px; cursor: pointer;">
                                        <path fill-rule="evenodd"
                                            d="M3.1 11.2a.5.5 0 0 1 .4-.2H6a.5.5 0 0 1 0 1H3.75L1.5 15h13l-2.25-3H10a.5.5 0 0 1 0-1h2.5a.5.5 0 0 1 .4.2l3 4a.5.5 0 0 1-.4.8H.5a.5.5 0 0 1-.4-.8z" />
                                        <path fill-rule="evenodd"
                                            d="M8 1a3 3 0 1 0 0 6 3 3 0 0 0 0-6M4 4a4 4 0 1 1 4.5 3.969V13.5a.5.5 0 0 1-1 0V7.97A4 4 0 0 1 4 3.999z" />
                                    </svg>


                                </a></td>


                        </tr>
                                         <tr>
                            <td>Borg Al Arab Sports Hall</td>
                            <td class="text-end">Alexandria</td>
                            <td class="text-end" style=""> <a href="https://maps.app.goo.gl/KMQnUtPWwrmzHbPg9"
                                    target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-pin-map" viewBox="0 0 16 16" style="width: 25px; height: 25px; margin-right:15px; cursor: pointer;">
                                        <path fill-rule="evenodd"
                                            d="M3.1 11.2a.5.5 0 0 1 .4-.2H6a.5.5 0 0 1 0 1H3.75L1.5 15h13l-2.25-3H10a.5.5 0 0 1 0-1h2.5a.5.5 0 0 1 .4.2l3 4a.5.5 0 0 1-.4.8H.5a.5.5 0 0 1-.4-.8z" />
                                        <path fill-rule="evenodd"
                                            d="M8 1a3 3 0 1 0 0 6 3 3 0 0 0 0-6M4 4a4 4 0 1 1 4.5 3.969V13.5a.5.5 0 0 1-1 0V7.97A4 4 0 0 1 4 3.999z" />
                                    </svg>


                                </a></td>


                        </tr>
                                         <tr>
                            <td>Arab Moqaolon Stadium</td>
                            <td class="text-end">Cairo</td>
                            <td class="text-end" style=""> <a href="https://maps.app.goo.gl/L77TCUVsUR5WErDo8"
                                    target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-pin-map" viewBox="0 0 16 16" style="width: 25px; height: 25px; margin-right:15px; cursor: pointer;">
                                        <path fill-rule="evenodd"
                                            d="M3.1 11.2a.5.5 0 0 1 .4-.2H6a.5.5 0 0 1 0 1H3.75L1.5 15h13l-2.25-3H10a.5.5 0 0 1 0-1h2.5a.5.5 0 0 1 .4.2l3 4a.5.5 0 0 1-.4.8H.5a.5.5 0 0 1-.4-.8z" />
                                        <path fill-rule="evenodd"
                                            d="M8 1a3 3 0 1 0 0 6 3 3 0 0 0 0-6M4 4a4 4 0 1 1 4.5 3.969V13.5a.5.5 0 0 1-1 0V7.97A4 4 0 0 1 4 3.999z" />
                                    </svg>


                                </a></td>


                        </tr>
                        </tr>
                                         <tr>
                            <td>New Captial Sports Hall</td>
                            <td class="text-end">Cairo</td>
                            <td class="text-end" style=""> <a href="https://maps.app.goo.gl/dPTLQjXzFMcc8wzM6"
                                    target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-pin-map" viewBox="0 0 16 16" style="width: 25px; height: 25px; margin-right:15px; cursor: pointer;">
                                        <path fill-rule="evenodd"
                                            d="M3.1 11.2a.5.5 0 0 1 .4-.2H6a.5.5 0 0 1 0 1H3.75L1.5 15h13l-2.25-3H10a.5.5 0 0 1 0-1h2.5a.5.5 0 0 1 .4.2l3 4a.5.5 0 0 1-.4.8H.5a.5.5 0 0 1-.4-.8z" />
                                        <path fill-rule="evenodd"
                                            d="M8 1a3 3 0 1 0 0 6 3 3 0 0 0 0-6M4 4a4 4 0 1 1 4.5 3.969V13.5a.5.5 0 0 1-1 0V7.97A4 4 0 0 1 4 3.999z" />
                                    </svg>


                                </a></td>


                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
