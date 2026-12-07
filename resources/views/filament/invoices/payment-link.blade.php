<div
    x-data="{
        copied: false,

        copyLink() {
            const input = this.$refs.paymentLink;

            input.focus();
            input.select();
            input.setSelectionRange(0, input.value.length);

            const copied = document.execCommand('copy');

            if (copied) {
                this.copied = true;

                setTimeout(() => {
                    this.copied = false;
                }, 2000);
            } else {
                console.error('Clipboard copy failed');
            }
        }
    }"
>
    <label class="block text-sm font-medium mb-2">
        Payment Link
    </label>

    <div class="flex gap-2">
        <input
            x-ref="paymentLink"
            type="text"
            value="{{ $link }}"
            readonly
            class="w-full rounded-lg border-gray-300"
        >

        <button
            type="button"
            x-on:click="copyLink"
            class="px-4 py-2 rounded-lg bg-primary-600 text-white"
        >
            <span x-show="!copied">
                Copy
            </span>

            <span x-show="copied">
                Copied!
            </span>
        </button>
    </div>
</div>