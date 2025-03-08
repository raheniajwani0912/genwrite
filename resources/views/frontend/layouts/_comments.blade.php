<!-- Blog Comments Section -->
@include('admin.layouts._alerts')

<div id="comments-section" class="py-5">
    <div class="container">
        <h3 class="mb-4 text-light">Comments</h3>

        <!-- Comment Form -->
        <div class="comment-form mb-5 p-4 rounded">
            <h5 class="text-light mb-3">Leave a Comment</h5>
            <form action="{{ route('comments.store') }}" method="POST">
                @csrf
                <input type="hidden" name="post_id" value="{{ $post->id }}">
                <div class="form-group">
                    <input
                        type="text"
                        name="name"
                        class="form-control bg-secondary text-light border-0 rounded"
                        placeholder="Your Name"
                        required
                    >
                </div>
                <div class="form-group">
                    <textarea
                        name="body"
                        class="form-control bg-secondary text-light border-0 rounded"
                        rows="4"
                        placeholder="Write your comment here..."
                        required
                    ></textarea>
                </div>
                <button class="btn btn-primary btn-block">
                    Post Comment <i class="fa fa-paper-plane ml-1"></i>
                </button>
            </form>
        </div>
    </div>
</div>
