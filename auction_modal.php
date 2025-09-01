<!-- auction_modal.php -->
<div class="modal fade" id="auctionModal" tabindex="-1" aria-labelledby="auctionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="auctionModalLabel">Auction Winner</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="winner-notification-content"></div>
                <a href="bid_payment.php?winners_notif_id=<?php echo isset($notification['winners_notif_id']) ? $notification['winners_notif_id'] : ''; ?>" class="btn btn-success mt-3">Proceed to Payment</a>
                <p class="mt-2 text-muted">Please make payment within 24 hours to secure your win.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
