docker run --rm -v "${PWD}:/local" openapitools/openapi-generator-cli generate \
    -i https://api.mangadex.org/docs/static/api.yaml \
    -g php \
    -o /local/generated/mangadex
