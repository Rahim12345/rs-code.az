<?php

return [
    'veb' => 'What is an SSL certificate?',
    'whyssl' => 'What is an SSL certificate?',
    'socket' => 'An SSL (Secure Sockets Layer) certificate is a digital document that confirms a website\'s address and encrypts the data sent between the browser and the server. Today its newer version, TLS, is actually used, but the name "SSL" has stuck. Once it is installed, the site opens with https:// and passwords, card and form data cannot be read in transit.',
    'domen' => 'The domain name of the site,',
    'certf' => 'A certificate contains:',
    'mekan' => 'In OV and EV certificates, also the company name and address',
    'certflong' => 'After installation the address changes from HTTP to HTTPS, where "S" stands for "secure". If there is no certificate or it has expired, the browser warns visitors that the connection is not secure. Free Let\'s Encrypt certificates are valid for 90 days and must renew automatically.',
    'sslnece' => ' How does an SSL certificate work?',
    'sslkripto' => 'SSL uses public-key cryptography: the server has two keys, a public one and a private one.',
    'sslkriptop' => 'Anyone can see the public key, while the private key stays on the server. When a browser connects, it checks the certificate and then agrees on a temporary encryption key with the server for that visit. All data sent afterwards is encrypted with that key, so someone in between (for example on public Wi-Fi) cannot read it.',
    'sslniye' => 'Why do you need an SSL certificate?',
    'sslkredit' => 'It protects card details, usernames, passwords and other sensitive data. It also:',
    'sslserver' => 'Encrypts data travelling between the browser and the server,',
    'sslgoogle' => 'Is taken into account by Google in ranking, though only as a lightweight signal,',
    'sslinam' => 'Builds and grows customer trust and confidence,',
    'sslreates' => 'Keeps you from losing customers to the browser\'s "not secure" warning.',
];
