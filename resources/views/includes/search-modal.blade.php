<div aria-hidden="true" class="modal fade search-modal" role="dialog" tabindex="-1">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true" class="fa fa-close"></span>
    </button>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="search-block clearfix">
                <form method="GET" action="{{ route('search') }}" dir="{{ lang() == 'en' ? 'ltr' : 'rtl' }}">
                    <div class="form-group">
                        <input class="form-control" value="{{ request('query') ?? '' }}" name="query" required
                            placeholder="eg: Computer Technology" type="text">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>