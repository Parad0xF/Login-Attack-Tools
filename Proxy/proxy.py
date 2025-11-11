import socketserver
import http.server
import gzip
from urllib.parse import urlparse
from http.client import HTTPConnection

#Proxy configuration
proxy_host = "127.0.0.1"
proxy_port = 8080

#Proxy handler
class ProxyHandler(http.server.BaseHTTPRequestHandler):
    def do_GET(self):
        self.handle_request("GET")

    def do_POST(self):
        self.handle_request("POST")

    def do_REQUEST(self):
        self.handle_request("REQUEST")


    def handle_request(self, method):
        print(f"Recived {method} from {self.client_address[0]} for URL: {self.path}")

        self.headers.add_header("X-Modified-By", "SimpleProxy")

        target_url = urlparse(self.path)

        conn = HTTPConnection(target_url.netloc)

        try:
            content_length = int(self.headers.get("Content-Length", 0))
            body = self.rfile.read(content_length) if content_length > 0 else None
            print(body)

            conn.request(method, target_url.path, body, headers=dict(self.headers))
            response = conn.getresponse()

            data = response.read()
            pretty_bytes = gzip.decompress(data)

            print(pretty_bytes)

            self.send_response(response.status)

            for header, value in response.getheaders():
                self.send_header(header, value)

            self.end_headers()
            self.wfile.write(data)
        
        except Exception as e:
            self.send_error(500, str(e))

        finally:
            conn.close()

if __name__ == "__main__":
    with socketserver.ThreadingTCPServer((proxy_host, proxy_port), ProxyHandler) as proxy_server:
        print(f"Proxy Server started at http://{proxy_host}:{proxy_port}")
        proxy_server.serve_forever()