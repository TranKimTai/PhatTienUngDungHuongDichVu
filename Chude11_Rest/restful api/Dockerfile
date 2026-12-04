
 #Build ReactJS
FROM node:24-alpine AS client-build

WORKDIR /app/client

COPY client/package*.json ./
RUN npm ci

COPY client/ ./
RUN npm run build


# Chạy Express
FROM node:24-alpine AS production

ENV NODE_ENV=production

WORKDIR /app/server

COPY server/package*.json ./
RUN npm ci --omit=dev

COPY server/ ./

# Sao chép ReactJS đã build
COPY --from=client-build \
    /app/client/dist /app/client/dist

EXPOSE 1202

CMD ["node", "server.js"]
