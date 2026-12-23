# BMS

A desktop app, built with Electron, for Binance P2P orders. It lists pending buy orders, checks the seller's bank details with Kuda, pays the seller through Kuda and marks the order as paid on Binance.

This is the beta. It moves real money, so read the known problems first.

## Running it

```bash
npm install
npm start
```

The source has placeholders such as `YOUR_BINANCE_API_KEY` and `YOUR_KUDA_API_KEY` where the credentials go. Never commit real ones.

`index.html` loads its styles and two scripts from `squeezeexchange.com/BMS`, not from the copies in this repo.

## Files

| File | What it is |
| --- | --- |
| `index.js` | Starts the app and opens the window |
| `index.html` | The main screen and the whole payment flow |
| `oldindex.html` | The previous version of the main screen |
| `getAccountNumber.php`, `makePayment.php` | Earlier server-side versions of the order lookup and payment |
| `demo.html`, `getListPage.html`, `orderNumber.html`, `success.html`, `test.html`, `testKuda.html` | Pages for trying single API calls |
| `listOfBank.json` | Bank names and codes |

## Known problems

- An order can be paid twice. The list reloads every 60 seconds and pays every order that is still pending, with a new random reference each time and no record of what was already paid.
- The name check is too weak. It compares which letters two names contain and accepts a 40% match, so unrelated names can pass.
- The order total goes into `AmountInKobo` without being converted from naira.
- An order is marked as paid once the status request succeeds, without checking the status of the payment itself.
- The credentials sit in the page, so anyone who has the app can read them.
