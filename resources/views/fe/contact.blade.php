@extends('fe.index')
@section('title', 'Liên hệ')

@section('css')
<link rel="stylesheet" href="{{ asset('css/contact.css') }}">
@endsection

@section('main')
    <section id="contact" class="contact">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 d-flex align-items-stretch">
                    <div class="info">
                        <div class="address">
                            <i class="fa fa-home"></i>
                            <h4>Địa chỉ:</h4>
                            <p>Điện Ngọc-Điện Bàn-Quảng Nam</p>
                        </div>
                        <div class="email">
                            <i class="fa fa-envelope"></i>
                            <h4>Email:</h4>
                            <p>bepnhaong@gmail.com</p>
                        </div>
                        <div class="phone">
                            <i class="fa fa-phone"></i>
                            <h4>Số điện thoại:</h4>
                            <p>039 885 4537</p>
                        </div>
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d958.9330985380086!2d108.25257119571465!3d15.97534537919167!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3142108997dc971f%3A0x1295cb3d313469c9!2zVHLGsOG7nW5nIMSQ4bqhaSBo4buNYyBDw7RuZyBuZ2jhu4cgVGjDtG5nIHRpbiB2w6AgVHJ1eeG7gW4gdGjDtG5nIFZp4buHdCAtIEjDoG4sIMSQ4bqhaSBo4buNYyDEkMOgIE7hurVuZw!5e0!3m2!1svi!2s!4v1732437834568!5m2!1svi!2s"
                            frameborder="0" style="border:0; width: 100%; height: 290px;" allowfullscreen>
                        </iframe>
                    </div>
                </div>

                <div class="col-lg-7 mt-5 mt-lg-0 d-flex align-items-stretch">
                    <form class="email-form" action="{{ route('send.contact') }}" method="POST">
                        @csrf
                        <h3>Thông tin của bạn</h3>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name">Tên <span style="color: red">*</span></label>
                                <input type="text" name="name" id="name" class="form-control"
                                    placeholder="Nhập tên" value="" required />
                            </div>
                            <div class="form-group col-md-6 mt-3 mt-md-0">
                                <label for="name">Số điện thoại <span style="color: red">*</span></label>
                                <input type="text" name="phone" id="phone" class="form-control"
                                    placeholder="Nhập số điện thoại" value="" required />
                            </div>
                        </div>
                        <div class="form-group mt-3">
                            <label for="name">Email <span style="color: red">*</span></label>
                            <input type="email" name="email" id="email" class="form-control"
                                placeholder="Nhập email" value="" required />
                        </div>
                        <div class="form-group mt-3">
                            <textarea name="contact" id="name" class="form-control" placeholder="Bạn đang gặp vấn đề gì" rows="5" required></textarea>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="form-control">Gửi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
