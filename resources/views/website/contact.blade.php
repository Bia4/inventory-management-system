@extends('website.layout')

@section('content')
<section class="py-5">
    <div class="container">
        <h2 class="fw-bold mb-2">Contact Us</h2>
        <p class="text-muted mb-4">Send us your message or product inquiry.</p>

        <div class="row g-4">
            <div class="col-md-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form>
                            <div class="mb-3">
                                <label class="form-label">Your Name</label>
                                <input type="text" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Message</label>
                                <textarea class="form-control" rows="5"></textarea>
                            </div>

                            <button type="button" class="btn btn-primary">
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h4 class="fw-bold">Store Information</h4>
                        <p class="text-muted mb-1">Email: info@technova.com</p>
                        <p class="text-muted mb-1">Phone: 0300-0000000</p>
                        <p class="text-muted">Location: Pakistan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection