FROM node:18-alpine
WORKDIR /app
COPY gateway/package.json ./gateway/
RUN cd gateway && npm install
COPY shared ./shared
COPY gateway ./gateway

WORKDIR /app/gateway
CMD ["npm", "start"]